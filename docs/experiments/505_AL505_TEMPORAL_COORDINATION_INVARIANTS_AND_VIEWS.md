# AL-505 — Инварианты временной координации и read-only evidence views

**Связанный документ:** [AL-AR04-505](../architecture/00AR-04_AL-AR04-505_TEMPORAL_COORDINATION_CONTRACTS_COGNITIVE_OPERATIONS_EVENT_STREAMS.md).  
**Статус:** documentary L1; 120 invariants; 10 read-only views.

## 1. Границы и полномочия

1. AL-505 is a cross-owner temporal contract, not an execution owner.
2. Every temporal request names one canonical next-decision owner.
3. AL-420 owns workflow scheduling, queues, dispatch and service lifecycle.
4. AL-441 owns cognitive operation sequencing and eligibility.
5. AL-073 owns Skill Runtime execution.
6. AL-113/423 own canonical state and clock synchronization.
7. AL-440 owns active temporal context and checkpoints.
8. AL-434 owns physical resource grants.
9. AL-417 owns external action authorization and effect verification.
10. AL-439 owns attentional access.
11. AL-418/245 preserve temporal memory and provenance.
12. AL-449 owns temporal reasoning representations.
13. AL-474 is a research evidence supplement, not a runtime scheduler.
14. AL-505 cannot dispatch, cancel, retry or execute.
15. A handoff cannot transfer canonical ownership implicitly.

## 2. Временные домены и происхождение

16. Event, ingestion and processing time are distinct fields.
17. Wall-clock and monotonic time are not interchangeable.
18. Logical order is not a wall-clock timestamp.
19. Domain/simulation time is not assumed to be real time.
20. Every timestamp carries a clock-domain reference.
21. Every clock domain declares units and epoch.
22. Clock resolution is distinct from accuracy.
23. Clock offset and drift are separately represented.
24. Uncertainty is preserved through transformations.
25. A timestamp without provenance is underspecified.
26. Source event time is distinct from receiver receipt time.
27. A manually estimated time is marked as estimated.
28. Clock assessment has an explicit validity interval.
29. Clock reset or restart creates a new clock-state assessment.
30. Clock synchronization does not prove event identity.

## 3. Порядок событий и интервалы

31. A total order is not fabricated from incomparable timestamps.
32. Partial order is retained when only some relations are known.
33. Causal dependencies may establish order independently of clock readings.
34. Overlapping uncertainty intervals do not establish strict before/after.
35. Temporal interval boundaries declare inclusive/exclusive semantics.
36. Duration and temporal distance are distinct.
37. An event's storage order is not its occurrence order.
38. A scheduler tie-break is marked as technical, not factual.
39. Simultaneity requires a declared tolerance and clock basis.
40. An interval relation is not reduced to a point timestamp.
41. A temporal contradiction is not repaired by sorting.
42. Event-time replay may have a different processing time.
43. Temporal order evidence retains source and method.
44. Missing temporal relations remain UNKNOWN.
45. A clock-domain conversion retains uncertainty and provenance.

## 4. Триггеры, окна и дедлайны

46. Periodic and event-triggered activation are distinct.
47. A trigger has a source, condition and rearm rule.
48. A periodic schedule has an anchor and clock domain.
49. A deadline has a hard/soft class and consequence owner.
50. Validity window and execution window are distinct.
51. Expected completion is not a deadline.
52. Review time is not an execution deadline.
53. Window boundaries and tolerance are explicit.
54. Jitter tolerance is task-specific, not universal.
55. Missed-period policy is explicit before catch-up.
56. Coalescing is not assumed safe for every operation.
57. Debounce does not erase the source event.
58. Duplicate trigger handling uses a declared idempotency/dedup key.
59. An expired request is not silently revived.
60. No time condition grants external action authorization.

## 5. Событийные потоки и поздние данные

61. Late, out-of-order and invalid events are distinct states.
62. Watermark semantics and source policy are recorded.
63. A watermark is not absolute proof that no late event can arrive.
64. Multi-source progress accounts for every required source.
65. Idle source treatment is explicit.
66. Late-event disposition is owner-governed and versioned.
67. Reopening a derived result preserves the prior version.
68. A replay preserves original event time and records new processing time.
69. Arrival order does not replace event-time order.
70. A stream completeness claim states its lateness assumptions.
71. Event-time windows use the declared clock and boundary rules.
72. A source clock jump invalidates affected progress assumptions.
73. Duplicate events are not counted twice without policy.
74. A dropped event has an explicit rationale and lineage.
75. Missing source progress cannot be silently treated as complete.

## 6. Исполнение, конкуренция и ресурсы

76. Readiness does not imply dispatch authorization.
77. Dispatch remains with AL-420 or the declared canonical owner.
78. Runtime execution remains with AL-073 and the operation owner.
79. Cognitive operation selection remains with AL-441.
80. Parallel operations require compatible state and dependency contracts.
81. Read/write conflicts use AL-440 transaction semantics.
82. A barrier requires named participants and acknowledgements.
83. A barrier does not require global cognitive suspension.
84. Priority inversion is diagnosed without bypassing resource ownership.
85. Starvation monitoring uses declared fairness policy.
86. Resource grants remain owned by AL-434.
87. Timeout uses a suitable monotonic clock.
88. Timeout does not prove non-execution.
89. Cancellation requires owner acknowledgement.
90. Retry requires idempotency and side-effect review.

## 7. Состояние, пауза и причинность

91. Resume validates checkpoint integrity and current owner revisions.
92. A pause is represented in the execution trace.
93. Stale checkpoints are blocked or replanned, not silently resumed.
94. World Model revisions are synchronized through AL-113/423.
95. Temporal bindings remain stored by AL-440.
96. Event boundaries are not inferred from scheduler ticks alone.
97. A cognitive cycle is not equated with a timer period.
98. Offline consolidation is governed by AL-110.
99. A deadline does not erase pending verification obligations.
100. Temporal precedence alone does not establish causality.
101. Causal claims route to AL-193/031/494.
102. Forecasts preserve origin, horizon and conditions.
103. Knowledge effective time differs from recorded time.
104. Historical versions remain available for historical queries.
105. Temporal changes create versioned state deltas.

## 8. Аудит, объяснение и качество

106. Every handoff has a receiver acknowledgement or explicit unknown state.
107. Every timing record identifies clock domains.
108. Latency components are measured separately.
109. Jitter and drift are not conflated.
110. Every state transition preserves prior version and evidence refs.
111. Missing trace segments remain explicit.
112. A technical completion is not a verified cognitive result.
113. Verification owner is explicit.
114. An explanation separates observation from causal interpretation.
115. A temporal policy change requires affected-owner approval.
116. Compatibility changes do not mutate old execution records.
117. Research claims do not prove runtime compliance.
118. Documentary checks do not prove empirical correctness.
119. Validation scenarios remain NOT_STARTED until executed.
120. No CI or runtime result is claimed without actual execution.

## 10 read-only evidence views

### EV505-V01 — Запрос и полномочия

**Поля:** request_id; requester_owner; target_owner; cognitive_identity_ref; goal_ref; operation_contract_ref; authority_ref; context_ref; owner_revisions; status.

**Режим:** read-only projection over existing AL-073/113/420/434/440/441/417/423 records. No new canonical store or scheduler.

### EV505-V02 — Clock domains и provenance

**Поля:** clock_domain_id; source_ref; time_scale_kind; unit; epoch; resolution; offset; drift; uncertainty; calibration_ref; validity; provenance.

**Режим:** read-only projection over existing AL-073/113/420/434/440/441/417/423 records. No new canonical store or scheduler.

### EV505-V03 — Временные ограничения

**Поля:** constraint_id; kind; earliest_start; latest_start; deadline; deadline_class; validity_window; execution_window; jitter_tolerance; consequence_owner.

**Режим:** read-only projection over existing AL-073/113/420/434/440/441/417/423 records. No new canonical store or scheduler.

### EV505-V04 — Триггеры и расписания

**Поля:** trigger_id; kind; event_type; predicate_ref; period; anchor; phase; debounce; deduplication_key; coalescing; missed_activation_policy; rearm_condition.

**Режим:** read-only projection over existing AL-073/113/420/434/440/441/417/423 records. No new canonical store or scheduler.

### EV505-V05 — Частичный порядок и зависимости

**Поля:** event_refs; relation_kind; predecessor_ref; successor_ref; causal_evidence_ref; clock_uncertainty; incomparable_pairs; dependency_status.

**Режим:** read-only projection over existing AL-073/113/420/434/440/441/417/423 records. No new canonical store or scheduler.

### EV505-V06 — Свежесть, watermark и lateness

**Поля:** source_ref; event_time; ingestion_time; processing_time; watermark; source_progress; lateness_policy; idle_source_state; disposition.

**Режим:** read-only projection over existing AL-073/113/420/434/440/441/417/423 records. No new canonical store or scheduler.

### EV505-V07 — Temporal readiness

**Поля:** request_ref; clock_status; trigger_status; window_status; dependency_status; freshness_status; checkpoint_status; resource_status; authorization_status; readiness.

**Режим:** read-only projection over existing AL-073/113/420/434/440/441/417/423 records. No new canonical store or scheduler.

### EV505-V08 — Dispatch и execution timing

**Поля:** handoff_ref; receiver_ack; queue_time; dispatch_time; start_time; completion_time; integration_time; verification_time; jitter; latency_components.

**Режим:** read-only projection over existing AL-073/113/420/434/440/441/417/423 records. No new canonical store or scheduler.

### EV505-V09 — Conflicts, cancellation и recovery

**Поля:** conflict_ref; timeout_ref; cancellation_ref; retry_eligibility; idempotency; side_effects; owner_ack; recovery_owner; stop_condition.

**Режим:** read-only projection over existing AL-073/113/420/434/440/441/417/423 records. No new canonical store or scheduler.

### EV505-V10 — Сквозной аудит и lineage

**Поля:** trace_id; event_refs; dispatch_refs; runtime_refs; state_revisions; owner_acknowledgements; verification_refs; missing_segments; contradictions; integrity_digest.

**Режим:** read-only projection over existing AL-073/113/420/434/440/441/417/423 records. No new canonical store or scheduler.