# AL-474 — Evidence invariants and read-only views

**Связанный пакет:** [AL-AR04-474](../architecture/00AR-04_AL-AR04-474_NEUROBIOLOGY_TEMPORAL_EVENT_CONTINUITY_EPISODIC_MEMORY.md).  
**Статус:** documentary L1; no new runtime owner.

## 72 invariants

1. AL-474 является documentary neuroscience evidence supplement, не новым runtime owner.
2. AL-245 сохраняет управление иерархией эпизодов/обобщений, консолидацией и реконструкцией с provenance.
3. AL-177/178 сохраняют свои существующие функции эпизодической памяти и консолидации; AL-474 их не заменяет.
4. AL-449 остаётся владельцем общих пространственно-временных отношений, интервалов и динамических сцен.
5. AL-247 сохраняет внутренние модели, предсказания, rollouts and counterfactual simulation.
6. AL-436 сохраняет семантическую интеграцию и модели смысла/event concepts.
7. AL-441 сохраняет исполнительную координацию, поддержание целей и мониторинг последовательности когнитивных операций.
8. AL-214 сохраняет обучение и перенос навыков.
9. AL-423 остаётся единственной canonical World Model.
10. AL-182/183 сохраняют происхождение, event lineage and ordering provenance.
11. AL-073 сохраняет единую Cognitive Identity/runtime.
12. AL-435 сохраняет эпистемическое состояние, происхождение знания и метакогнитивную оценку.
13. AL-474 не создаёт вторую эпизодическую память, временную память, event store, temporal graph, time index or World Model.
14. AL-474 не создаёт самостоятельный механизм event segmentation в runtime.
15. Event segmentation, event boundary, episode, situation model and narrative are distinct constructs.
16. Event boundaries may be externally or internally driven.
17. Boundary detection is task-, context-, timescale- and observer-dependent.
18. Prediction error and event segmentation overlap conceptually but are not identical.
19. Not every prediction error produces a new event boundary.
20. Not every event boundary requires a large sensory change.
21. Goal, affective and motivational state changes may contribute to event boundaries.
22. Neural boundary response does not by itself establish conscious event recognition.
23. Hippocampal time cells are not literal clocks or a universal timestamp register.
24. Time-cell evidence must retain species, task, timescale and recording method.
25. Temporal order, duration, temporal distance and calendar time are not interchangeable.
26. Relative order does not determine exact timestamps.
27. Temporal precedence alone does not establish causality.
28. An event sequence can be reconstructed without proving its causal mechanism.
29. Event segmentation can improve some memory dimensions and impair others.
30. Item recognition, source memory, order memory and temporal binding must be measured separately.
31. Event integration must not erase the identity of constituent episodes.
32. Pattern separation and pattern completion are not interchangeable.
33. Reinstatement, replay, reconstruction and prospective simulation remain distinct.
34. Replay-like neural activity does not prove exact replay of a complete episode.
35. Prospective simulation is not an observation or a remembered fact.
36. Schema-consistent detail is not direct episodic evidence.
37. Unknown temporal intervals remain UNKNOWN, not inferred zero-duration gaps.
38. Missing events are distinct from events known not to have occurred.
39. Clock drift and synchronization error must remain explicit.
40. Timestamp precision must not exceed source precision.
41. Time zones and calendar systems must be normalized without discarding original values.
42. Source time, event time, recording time and processing time are distinct.
43. Language tense and aspect do not guarantee event-time truth.
44. Narrative coherence is not proof of factual accuracy.
45. Internal state boundaries and external environmental boundaries are separately recorded.
46. Event granularity is task-dependent; there is no universal optimal segmentation.
47. Boundary thresholds are empirical/model-specific, not fixed biological constants.
48. Short and long timescales may rely on partially distinct mechanisms.
49. Temporal context drift is not equivalent to elapsed wall-clock time.
50. Sequence learning does not automatically imply causal understanding.
51. Temporal association does not establish mechanism.
52. Source memory and temporal context memory require separate evidence.
53. Order reconstruction under missing data must preserve alternative orderings.
54. Conflicting source timelines must not be averaged into a fabricated exact time.
55. Event models may be updated, split, merged or left unresolved only with explicit provenance.
56. Merge operations must preserve prior episode identities and source lineage.
57. Segmentation must not delete continuity links between adjacent events.
58. Continuity must not force merging of distinct events.
59. Temporal relations are typed and may be partial, uncertain or overlapping.
60. Intervals may be open, closed, bounded, unbounded or uncertain according to evidence.
61. Neural evidence methods have different causal and temporal resolution.
62. fMRI, EEG/MEG, intracranial recordings, lesions, stimulation and behavior are not interchangeable.
63. Single-unit findings must not be generalized directly to all humans or all tasks.
64. Cross-species transfer requires ecological and task equivalence.
65. Clinical populations are not used to infer universal normative mechanisms.
66. Negative and null results remain visible.
67. Competing theoretical accounts remain separately represented.
68. Research review records preserve source, population, task, method and limitation.
69. AL-474 evidence views are read-only and do not mutate canonical memory or world state.
70. Any architecture change must be proposed to the existing owner and reviewed; no owner is created here.
71. Documentary scenario status NOT_STARTED remains until an actual review is performed.
72. No runtime implementation, SQL migration, human/animal experiment, neural recording/stimulation or clinical procedure is claimed.
73. No CI or GitHub Actions workflow is run.
74. Documentary consistency does not prove biological mechanism or IThink cognitive performance.

## 10 read-only evidence views

### EV474-V01 — Temporal construct taxonomy

Event, episode, situation, narrative, order, duration, temporal distance, temporal context and timestamp distinctions.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV474-V02 — Event boundary evidence

External/internal boundary cues, segmentation task, event granularity, model shift, observer agreement and uncertainty.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV474-V03 — Hippocampal temporal coding

Time cells, temporal context codes, hippocampal/entorhinal regions, species, tasks, recording methods and limits.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV474-V04 — Boundary-memory trade-off

Separate item, source, order, temporal binding, recognition and interference outcomes around boundaries.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV474-V05 — Integration and differentiation

Event conjunction, context overlap, pattern separation/completion, schema integration and episode identity preservation.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV474-V06 — Temporal order and duration

Relative sequence, absolute timestamps, elapsed duration, interval estimation, temporal distance and clock uncertainty.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV474-V07 — Replay, retrieval and prospective simulation

Replay, reinstatement, reconstruction, recall and imagined future sequence evidence kept distinct.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV474-V08 — Internal/external state boundaries

Goal, affective, motivational, action and environmental changes as candidate event-boundary signals.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV474-V09 — Theory comparison and falsifiable predictions

Event segmentation, event horizon, temporal context, prediction-error, event-conjunction and schema theories.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV474-V10 — Canonical owner and provenance audit

Read-only evidence-to-owner mapping for AL-245/177/178/449/247/436/441/214/423/182/183/435/073.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

## Structural checks

1. 36 unique sequential algorithms AL474.01–AL474.36.
2. 72 numbered invariants.
3. 10 unique evidence-view IDs EV474-V01–V10.
4. 96 unique review scenarios T387-001–T387-096, 8 groups × 12.
5. Every scenario remains NOT_STARTED until actually performed.
6. Existing owners AL-245/177/178/449/247/436/441/214/423/182/183/435/073 remain unchanged.
7. No second episodic memory, temporal memory, event store, temporal graph, time index or World Model.
