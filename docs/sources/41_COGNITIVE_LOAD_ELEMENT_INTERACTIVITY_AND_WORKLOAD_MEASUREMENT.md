# Research 41 — Cognitive Load, Element Interactivity & Workload Measurement

**Research ID:** 41  
**Target architecture:** AL-AR04-342 — Cognitive Load Estimation & Workload State Observation  
**Status:** RESEARCH_GROUNDED / ARCHITECTURE_MAPPING_REQUIRED  
**Evidence rule:** published findings support measurement design hypotheses; they do not prove that an IThink estimator is valid or implemented.

---

## 1. Research question

How can IThink estimate the *structure and sources of cognitive workload* in its current reasoning workspace without confusing semantic complexity with CPU/RAM consumption, treating one scalar as a complete description, or assuming that human cognitive-load measures transfer directly to software?

AL-342 therefore observes a typed workload vector and its uncertainty. AL-322 remains the owner of control decisions and resource allocation; AL-321 remains the owner of workspace state and resource accounting; AL-272-35 remains the owner of metareasoning and computation-cost models.

## 2. Research sources

### 2.1 Element interactivity and task complexity

**Chen, O., Paas, F. & Sweller, J. (2023).** *A Cognitive Load Theory Approach to Defining and Measuring Task Complexity Through Element Interactivity*. Educational Psychology Review, 35, 63.  
DOI: https://doi.org/10.1007/s10648-023-09782-w  
Open article: https://link.springer.com/article/10.1007/s10648-023-09782-w

The review argues that task complexity depends on element interactivity: the structure of the information being processed and the knowledge available to the learner. Counting isolated elements alone is insufficient; the relationships among simultaneously relevant elements matter. Prior knowledge changes the effective complexity.

**Transfer hypothesis:** estimate nodes and *active dependency relations* in a task graph, not merely token count, file count or number of subtasks. Distinguish raw graph size from the subset of elements that must be jointly active. Represent familiarity/available schema only when a canonical owner provides evidence; do not infer expertise from a single successful answer.

**Limit:** this is a human learning/cognitive-load framework. Its constructs are not direct measurements of a software agent's internal mental state.

### 2.2 Cognitive load is multidimensional

**Klepsch-related measurement discussion and programming context (2024).** *Differentiated measurement of cognitive loads in computer programming*.  
https://link.springer.com/article/10.1007/s12528-024-09411-7

The paper summarizes measurement approaches distinguishing task-related mental load, invested mental effort and performance, and discusses differentiated intrinsic, germane and extraneous load instruments. It emphasizes that different components require distinct interpretation.

**Transfer hypothesis:** keep separate dimensions for intrinsic task structure, interaction/coordination overhead, avoidable representation or retrieval overhead, and productive integration/learning work. These are engineering observables, not a claim that IThink experiences human subjective effort.

**Limit:** questionnaire scales and learner self-reports do not directly apply to a machine process. The proposed IThink dimensions are an operational adaptation requiring empirical validation.

### 2.3 No single physiological measure is sufficient

**Measuring mental workload using physiological measures: a systematic review (2019).** Applied Ergonomics, 74, 221–232.  
DOI: https://doi.org/10.1016/j.apergo.2018.08.028

The review reports that physiological measures can be sensitive to workload, but no single measure satisfies every measurement requirement and some measures are inappropriate in particular environments. Triangulation is recommended.

**Transfer hypothesis:** no single proxy (active node count, context size, uncertainty, elapsed time, branching factor or CPU load) can stand for total cognitive workload. Use a typed vector, provenance, validity range and missingness flags. Combine indicators only under a declared, tested model.

**Limit:** physiological findings are about human operators. They do not validate machine-side graph metrics.

### 2.4 Physiological workload estimation is indirect and context-sensitive

**Cognitive workload estimation using physiological measures: a review (2024).**  
https://pmc.ncbi.nlm.nih.gov/articles/PMC11297869/

The review describes workload as task demands relative to working-memory resources and discusses intrinsic, extraneous and germane load. It also emphasizes combining workload indicators with behavioral performance rather than treating one signal as conclusive.

**Transfer hypothesis:** workload estimates should be interpreted alongside task progress, error rates, unresolved dependencies and quality signals. High estimated load with strong progress differs from high load with stalled progress; neither should be collapsed into a single label.

**Limit:** the paper surveys human physiological measures and cognitive constructs. The architecture must not imply that a graph estimator measures neural or subjective load.

### 2.5 Task complexity has competing definitions

**Liu, P. & Li, Z. (2012).** *Task complexity: A review and conceptualization framework*. International Journal of Industrial Ergonomics, 42(6), 553–568.  
DOI: https://doi.org/10.1016/j.ergon.2012.09.001

The review notes that task complexity has been defined through structural, resource-requirement and interaction perspectives, and that terminology is not fully unified.

**Transfer hypothesis:** AL-342 explicitly names which complexity perspective each metric represents. A metric must not be relabeled as total complexity without an approved aggregation model and validation.

**Limit:** conceptual frameworks do not supply a universal numeric complexity formula.

### 2.6 Multiple resource dimensions and interference

**Wickens' Multiple Resource Theory** is discussed in the workload literature; a useful synthesis is:  
https://www.sciencedirect.com/science/article/pii/S0003687011000123

The literature distinguishes resource demands by dimensions such as input/output modality, processing code and response execution, and predicts greater competition when concurrent tasks demand overlapping resources.

**Transfer hypothesis:** estimate *resource-domain contention* between concurrent cognitive operations (e.g. shared working-set artifacts, same mutable context, same specialized executor, same evidence dependency) separately from total task complexity. Use explicit contention evidence rather than assuming that parallel tasks are independent.

**Limit:** the human multiple-resource model is not a ready-made software scheduler. AL-342 only reports observed overlap/competition indicators; AL-322 decides what to do.

## 3. Cross-source synthesis

1. Complexity is relational: element interactions and active dependencies matter, not just the number of items.
2. Task complexity, cognitive workload, computational cost and observed performance are distinct constructs.
3. No single proxy is sufficient across all tasks and environments.
4. Workload indicators must retain units, scope, timestamp, provenance, uncertainty and applicability.
5. The same task graph can impose different effective demands depending on available validated knowledge/schema.
6. A high workload estimate does not imply poor performance; progress and error signals must be reported separately.
7. Concurrent tasks may compete for overlapping representations or specialized resources even when CPU capacity remains available.
8. Human self-report and physiological measures are not machine-state measurements.
9. Aggregation requires a task-family-specific validated model; until then the vector remains non-scalar.
10. Missing measurements are UNKNOWN, not zero.
11. An estimator must expose stale inputs and out-of-domain use.
12. The workload observer must not schedule, interrupt, prioritize or rewrite canonical state.

## 4. Architecture mapping

| Research finding | AL-342 mechanism | Validation family |
|---|---|---|
| Element interactivity | AL342.03–.08 | T254-001–018 |
| Intrinsic/coordination/avoidable load separation | AL342.09–.13 | T254-019–030 |
| Multi-indicator measurement | AL342.14–.20 | T254-031–048 |
| Concurrent resource contention | AL342.21–.25 | T254-049–060 |
| Uncertainty, provenance and calibration | AL342.26–.31 | T254-061–072 |
| Read-only handoff to control owners | AL342.32–.36 | T254-073–084 |

## 5. Boundaries and unresolved questions

- AL-342 does not allocate CPU, RAM, tokens, time, network calls or executor slots.
- AL-342 does not create a second workspace, task graph, memory, goal store, scheduler, queue, control plane or learning ledger.
- AL-342 does not infer a human's fatigue, emotion, intelligence, attention or physiological state.
- AL-342 does not treat the number of graph nodes as a validated workload score.
- The owner of canonical task-graph and active-working-set interfaces must confirm exact schemas before implementation.
- Calibration must be stratified by task family, algorithm version, hardware/runtime and workload distribution.
- No cited source validates the proposed IThink metrics or thresholds; thresholds remain NOT_ESTABLISHED.
- Human review is required before any estimate is used to justify reducing mandatory verification or changing user-visible commitments.

## 6. References

1. Chen, O., Paas, F. & Sweller, J. (2023). *A Cognitive Load Theory Approach to Defining and Measuring Task Complexity Through Element Interactivity*. https://doi.org/10.1007/s10648-023-09782-w
2. *Differentiated measurement of cognitive loads in computer programming* (2024). https://link.springer.com/article/10.1007/s12528-024-09411-7
3. *Measuring mental workload using physiological measures: a systematic review* (2019). https://doi.org/10.1016/j.apergo.2018.08.028
4. *Cognitive workload estimation using physiological measures: a review* (2024). https://pmc.ncbi.nlm.nih.gov/articles/PMC11297869/
5. Liu, P. & Li, Z. (2012). *Task complexity: A review and conceptualization framework*. https://doi.org/10.1016/j.ergon.2012.09.001
6. Wickens, C. D. Multiple Resource Theory; overview of workload and resource competition: https://www.sciencedirect.com/science/article/pii/S0003687011000123
