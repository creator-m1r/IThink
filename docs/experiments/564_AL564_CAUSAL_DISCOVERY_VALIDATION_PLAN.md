# AL-564 — Validation plan and experiment catalogue

**Status:** all scenarios NOT_STARTED. **Execution claim:** none. These are specifications for future controlled validation, not evidence that an implementation or experiment exists.

## 1. Validation protocol

Each scenario must record specification version, setup data and licenses, graph/model alternatives, assumptions, execution environment, method/software version, expected result, observed result, deviations, failure analysis, evidence artifacts and reviewer. Scenarios must distinguish unit-level invariants, integration behavior, statistical identification and scientific validity. Passing a software test does not prove a causal claim; passing an empirical study does not prove implementation correctness.

## 2. Scenarios

### EXP-564-001 — Question framing and data lineage

- **Status:** NOT_STARTED
- **Purpose:** Register a causal question with an explicit target population and estimand.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-002 — Question framing and data lineage

- **Status:** NOT_STARTED
- **Purpose:** Distinguish an association question from a causal-effect question.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-003 — Question framing and data lineage

- **Status:** NOT_STARTED
- **Purpose:** Preserve source provenance through variable derivation.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-004 — Question framing and data lineage

- **Status:** NOT_STARTED
- **Purpose:** Detect unit mismatch in a variable dictionary.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-005 — Question framing and data lineage

- **Status:** NOT_STARTED
- **Purpose:** Distinguish a proxy from its latent construct.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-006 — Question framing and data lineage

- **Status:** NOT_STARTED
- **Purpose:** Represent missingness separately from observed zero.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-007 — Question framing and data lineage

- **Status:** NOT_STARTED
- **Purpose:** Preserve treatment assignment and treatment receipt as distinct variables.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-008 — Question framing and data lineage

- **Status:** NOT_STARTED
- **Purpose:** Detect a changed measurement protocol across study periods.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-009 — Question framing and data lineage

- **Status:** NOT_STARTED
- **Purpose:** Audit selection into an observed sample.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-010 — Question framing and data lineage

- **Status:** NOT_STARTED
- **Purpose:** Keep simulated records out of empirical evidence.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-011 — Graph discovery and ambiguity

- **Status:** NOT_STARTED
- **Purpose:** Build alternative causal graphs for the same observational distribution.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-012 — Graph discovery and ambiguity

- **Status:** NOT_STARTED
- **Purpose:** Preserve a Markov-equivalence class when edge orientation is unresolved.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-013 — Graph discovery and ambiguity

- **Status:** NOT_STARTED
- **Purpose:** Represent a latent common cause as unobserved rather than absent.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-014 — Graph discovery and ambiguity

- **Status:** NOT_STARTED
- **Purpose:** Detect a possible collider introduced by selection.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-015 — Graph discovery and ambiguity

- **Status:** NOT_STARTED
- **Purpose:** Represent reverse causation as a competing graph.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-016 — Graph discovery and ambiguity

- **Status:** NOT_STARTED
- **Purpose:** Reject a causal edge supported only by correlation.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-017 — Graph discovery and ambiguity

- **Status:** NOT_STARTED
- **Purpose:** Represent a feedback process using time-indexed variables.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-018 — Graph discovery and ambiguity

- **Status:** NOT_STARTED
- **Purpose:** Check graph acyclicity only under a declared DAG assumption.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-019 — Graph discovery and ambiguity

- **Status:** NOT_STARTED
- **Purpose:** Retain graph-specific assumptions and provenance.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-020 — Graph discovery and ambiguity

- **Status:** NOT_STARTED
- **Purpose:** Detect a causal graph node without an operational definition.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-021 — Confounding and identifiability

- **Status:** NOT_STARTED
- **Purpose:** Identify a backdoor adjustment set under a declared graph.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-022 — Confounding and identifiability

- **Status:** NOT_STARTED
- **Purpose:** Reject an adjustment set that conditions on a collider.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-023 — Confounding and identifiability

- **Status:** NOT_STARTED
- **Purpose:** Return NOT_IDENTIFIABLE when unmeasured confounding is unresolved.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-024 — Confounding and identifiability

- **Status:** NOT_STARTED
- **Purpose:** Evaluate positivity violations for the target population.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-025 — Confounding and identifiability

- **Status:** NOT_STARTED
- **Purpose:** Distinguish a point-identified effect from partial identification bounds.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-026 — Confounding and identifiability

- **Status:** NOT_STARTED
- **Purpose:** Document instrumental-variable assumptions.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-027 — Confounding and identifiability

- **Status:** NOT_STARTED
- **Purpose:** Test a frontdoor identification claim against its conditions.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-028 — Confounding and identifiability

- **Status:** NOT_STARTED
- **Purpose:** Separate selection bias from confounding.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-029 — Confounding and identifiability

- **Status:** NOT_STARTED
- **Purpose:** Compare identification across competing graphs.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-030 — Confounding and identifiability

- **Status:** NOT_STARTED
- **Purpose:** State which new measurement could resolve non-identifiability.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-031 — Interventions and ethics

- **Status:** NOT_STARTED
- **Purpose:** Distinguish hard and soft intervention semantics.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-032 — Interventions and ethics

- **Status:** NOT_STARTED
- **Purpose:** Specify randomized treatment assignment and adherence separately.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-033 — Interventions and ethics

- **Status:** NOT_STARTED
- **Purpose:** Assess a natural experiment's assignment mechanism.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-034 — Interventions and ethics

- **Status:** NOT_STARTED
- **Purpose:** Block an unauthorized physical intervention.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-035 — Interventions and ethics

- **Status:** NOT_STARTED
- **Purpose:** Require a stop condition and monitoring plan.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-036 — Interventions and ethics

- **Status:** NOT_STARTED
- **Purpose:** Represent multiple treatment versions explicitly.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-037 — Interventions and ethics

- **Status:** NOT_STARTED
- **Purpose:** Detect contamination between treatment and control groups.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-038 — Interventions and ethics

- **Status:** NOT_STARTED
- **Purpose:** Plan a discriminating experiment across rival mechanisms.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-039 — Interventions and ethics

- **Status:** NOT_STARTED
- **Purpose:** Evaluate intervention feasibility separately from information gain.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-040 — Interventions and ethics

- **Status:** NOT_STARTED
- **Purpose:** Preserve adverse events in the experiment record.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-041 — Mechanism construction and equations

- **Status:** NOT_STARTED
- **Purpose:** Build a structural equation with dimensional consistency.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-042 — Mechanism construction and equations

- **Status:** NOT_STARTED
- **Purpose:** Detect an omitted exogenous factor in an equation.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-043 — Mechanism construction and equations

- **Status:** NOT_STARTED
- **Purpose:** Represent mechanism components and intermediate states.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-044 — Mechanism construction and equations

- **Status:** NOT_STARTED
- **Purpose:** Keep an unknown mechanism link explicit.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-045 — Mechanism construction and equations

- **Status:** NOT_STARTED
- **Purpose:** Distinguish a structural equation from an empirical observation.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-046 — Mechanism construction and equations

- **Status:** NOT_STARTED
- **Purpose:** Represent boundary conditions and operating regime.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-047 — Mechanism construction and equations

- **Status:** NOT_STARTED
- **Purpose:** Detect a threshold or saturation regime.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-048 — Mechanism construction and equations

- **Status:** NOT_STARTED
- **Purpose:** Model a delayed causal effect.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-049 — Mechanism construction and equations

- **Status:** NOT_STARTED
- **Purpose:** Represent a feedback mechanism without erasing the cycle.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-050 — Mechanism construction and equations

- **Status:** NOT_STARTED
- **Purpose:** Test a mechanism with an independent discriminating prediction.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-051 — Counterfactual and dynamic reasoning

- **Status:** NOT_STARTED
- **Purpose:** Specify a counterfactual query with factual context.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-052 — Counterfactual and dynamic reasoning

- **Status:** NOT_STARTED
- **Purpose:** Reject an individual counterfactual inferred from a population average alone.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-053 — Counterfactual and dynamic reasoning

- **Status:** NOT_STARTED
- **Purpose:** Distinguish counterfactual output from observed outcome.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-054 — Counterfactual and dynamic reasoning

- **Status:** NOT_STARTED
- **Purpose:** Represent time-varying confounding.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-055 — Counterfactual and dynamic reasoning

- **Status:** NOT_STARTED
- **Purpose:** Detect nonstationarity across two environments.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-056 — Counterfactual and dynamic reasoning

- **Status:** NOT_STARTED
- **Purpose:** Preserve uncertainty about event order within an aggregated time bin.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-057 — Counterfactual and dynamic reasoning

- **Status:** NOT_STARTED
- **Purpose:** Model hysteresis using system history.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-058 — Counterfactual and dynamic reasoning

- **Status:** NOT_STARTED
- **Purpose:** Return NOT_IDENTIFIABLE for an unsupported unit-level counterfactual.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-059 — Counterfactual and dynamic reasoning

- **Status:** NOT_STARTED
- **Purpose:** Distinguish direct and total effects.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-060 — Counterfactual and dynamic reasoning

- **Status:** NOT_STARTED
- **Purpose:** Record assumptions behind a mediation analysis.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-061 — Validation and falsification

- **Status:** NOT_STARTED
- **Purpose:** Separate predictive accuracy from causal validity.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-062 — Validation and falsification

- **Status:** NOT_STARTED
- **Purpose:** Design a negative control with explicit causal rationale.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-063 — Validation and falsification

- **Status:** NOT_STARTED
- **Purpose:** Interpret a non-significant result with power and precision.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-064 — Validation and falsification

- **Status:** NOT_STARTED
- **Purpose:** Apply equivalence bounds before claiming a null effect.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-065 — Validation and falsification

- **Status:** NOT_STARTED
- **Purpose:** Compare model robustness across alternative graph structures.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-066 — Validation and falsification

- **Status:** NOT_STARTED
- **Purpose:** Test invariance across environments.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-067 — Validation and falsification

- **Status:** NOT_STARTED
- **Purpose:** Downgrade a model after a failed critical assumption.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-068 — Validation and falsification

- **Status:** NOT_STARTED
- **Purpose:** Preserve a counterexample and revise scope.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-069 — Validation and falsification

- **Status:** NOT_STARTED
- **Purpose:** Keep discovery and validation datasets separate.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-070 — Validation and falsification

- **Status:** NOT_STARTED
- **Purpose:** Report a failed replication without erasing prior evidence.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-071 — Principles, uncertainty and governance

- **Status:** NOT_STARTED
- **Purpose:** Induce a scoped scientific principle candidate from replicated regularity.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-072 — Principles, uncertainty and governance

- **Status:** NOT_STARTED
- **Purpose:** Retain exceptions to a principle candidate.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-073 — Principles, uncertainty and governance

- **Status:** NOT_STARTED
- **Purpose:** Distinguish mathematical theorem from empirical law.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-074 — Principles, uncertainty and governance

- **Status:** NOT_STARTED
- **Purpose:** Reject causal transfer based on analogy alone.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-075 — Principles, uncertainty and governance

- **Status:** NOT_STARTED
- **Purpose:** Test a transferred mechanism in the target domain.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-076 — Principles, uncertainty and governance

- **Status:** NOT_STARTED
- **Purpose:** Decompose uncertainty into structural and parameter components.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-077 — Principles, uncertainty and governance

- **Status:** NOT_STARTED
- **Purpose:** Propagate privacy and licensing restrictions.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-078 — Principles, uncertainty and governance

- **Status:** NOT_STARTED
- **Purpose:** Route a contradiction to AL-562.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-079 — Principles, uncertainty and governance

- **Status:** NOT_STARTED
- **Purpose:** Require canonical owner approval for knowledge promotion.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-080 — Principles, uncertainty and governance

- **Status:** NOT_STARTED
- **Purpose:** Produce an auditable explanation separating observed, inferred, assumed and simulated claims.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.


## 3. Acceptance boundary

The catalogue defines future verification work. Until scenarios are executed by a real implementation and independently reviewed, every result remains NOT_STARTED. Documentation completeness, generated examples and model-authored explanations are not runtime or scientific validation.

### EXP-564-081 — Mechanism boundaries, hidden factors and scale

- **Status:** NOT_STARTED
- **Purpose:** Detect an omitted environmental input at a mechanism boundary.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-082 — Mechanism boundaries, hidden factors and scale

- **Status:** NOT_STARTED
- **Purpose:** Distinguish a component's causal role from its mere presence.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-083 — Mechanism boundaries, hidden factors and scale

- **Status:** NOT_STARTED
- **Purpose:** Represent parallel and sequential mechanism activities.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-084 — Mechanism boundaries, hidden factors and scale

- **Status:** NOT_STARTED
- **Purpose:** Identify a scale mismatch between micro-level mechanism and macro-level outcome.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-085 — Mechanism boundaries, hidden factors and scale

- **Status:** NOT_STARTED
- **Purpose:** Test whether an aggregate relation survives disaggregation.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-086 — Mechanism boundaries, hidden factors and scale

- **Status:** NOT_STARTED
- **Purpose:** Preserve an unknown internal mechanism segment.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-087 — Mechanism boundaries, hidden factors and scale

- **Status:** NOT_STARTED
- **Purpose:** Distinguish a necessary condition from a sufficient condition.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-088 — Mechanism boundaries, hidden factors and scale

- **Status:** NOT_STARTED
- **Purpose:** Represent enabling, triggering and sustaining causes separately.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-089 — Mechanism boundaries, hidden factors and scale

- **Status:** NOT_STARTED
- **Purpose:** Detect a mechanism regime change after a threshold.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-090 — Mechanism boundaries, hidden factors and scale

- **Status:** NOT_STARTED
- **Purpose:** Compare two mechanisms that produce the same observed outcome.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-091 — Time series, feedback and changing environments

- **Status:** NOT_STARTED
- **Purpose:** Distinguish contemporaneous association from lagged causal influence.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-092 — Time series, feedback and changing environments

- **Status:** NOT_STARTED
- **Purpose:** Detect a feedback loop hidden by coarse temporal sampling.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-093 — Time series, feedback and changing environments

- **Status:** NOT_STARTED
- **Purpose:** Test a causal model under a known regime shift.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-094 — Time series, feedback and changing environments

- **Status:** NOT_STARTED
- **Purpose:** Compare causal graphs across environments.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-095 — Time series, feedback and changing environments

- **Status:** NOT_STARTED
- **Purpose:** Check whether a proposed invariant relation survives environment changes.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-096 — Time series, feedback and changing environments

- **Status:** NOT_STARTED
- **Purpose:** Represent a delayed treatment effect with distributed lags.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-097 — Time series, feedback and changing environments

- **Status:** NOT_STARTED
- **Purpose:** Distinguish transient response from steady-state response.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-098 — Time series, feedback and changing environments

- **Status:** NOT_STARTED
- **Purpose:** Test stability under a bounded parameter perturbation.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-099 — Time series, feedback and changing environments

- **Status:** NOT_STARTED
- **Purpose:** Represent a time-varying confounder in longitudinal data.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-100 — Time series, feedback and changing environments

- **Status:** NOT_STARTED
- **Purpose:** Reject stationary pooling when the generating process changes.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-101 — Statistical method selection and uncertainty

- **Status:** NOT_STARTED
- **Purpose:** Choose a discovery method compatible with sample size and variable types.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-102 — Statistical method selection and uncertainty

- **Status:** NOT_STARTED
- **Purpose:** Record conditional-independence test assumptions.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-103 — Statistical method selection and uncertainty

- **Status:** NOT_STARTED
- **Purpose:** Compare score-based and constraint-based graph candidates.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-104 — Statistical method selection and uncertainty

- **Status:** NOT_STARTED
- **Purpose:** Separate uncertainty due to finite samples from graph ambiguity.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-105 — Statistical method selection and uncertainty

- **Status:** NOT_STARTED
- **Purpose:** Report parameter sensitivity under alternative functional forms.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-106 — Statistical method selection and uncertainty

- **Status:** NOT_STARTED
- **Purpose:** Detect overfitting in causal graph search.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-107 — Statistical method selection and uncertainty

- **Status:** NOT_STARTED
- **Purpose:** Evaluate a nonlinear effect without assuming linearity.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-108 — Statistical method selection and uncertainty

- **Status:** NOT_STARTED
- **Purpose:** Represent uncertainty in edge orientation.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-109 — Statistical method selection and uncertainty

- **Status:** NOT_STARTED
- **Purpose:** Compare partial-identification bounds under rival assumptions.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-110 — Statistical method selection and uncertainty

- **Status:** NOT_STARTED
- **Purpose:** Report uncertainty when data support multiple causal models.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-111 — Scientific transfer, audit and explanatory output

- **Status:** NOT_STARTED
- **Purpose:** Transfer a mechanism analogy while retaining target-domain uncertainty.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-112 — Scientific transfer, audit and explanatory output

- **Status:** NOT_STARTED
- **Purpose:** Detect a false universalization from a narrow experimental regime.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-113 — Scientific transfer, audit and explanatory output

- **Status:** NOT_STARTED
- **Purpose:** Generate a falsification test for a candidate scientific principle.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-114 — Scientific transfer, audit and explanatory output

- **Status:** NOT_STARTED
- **Purpose:** Retain a failed prediction in the scientific evidence history.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-115 — Scientific transfer, audit and explanatory output

- **Status:** NOT_STARTED
- **Purpose:** Distinguish a constitutive relation from an efficient causal relation.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-116 — Scientific transfer, audit and explanatory output

- **Status:** NOT_STARTED
- **Purpose:** Verify dimensional consistency of a proposed scientific principle.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-117 — Scientific transfer, audit and explanatory output

- **Status:** NOT_STARTED
- **Purpose:** Route a proposed causal knowledge update to its canonical owner.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-118 — Scientific transfer, audit and explanatory output

- **Status:** NOT_STARTED
- **Purpose:** Produce a causal report with assumptions and unresolved alternatives.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-119 — Scientific transfer, audit and explanatory output

- **Status:** NOT_STARTED
- **Purpose:** Reconstruct the full lineage from a scientific principle to raw evidence.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.

### EXP-564-120 — Scientific transfer, audit and explanatory output

- **Status:** NOT_STARTED
- **Purpose:** Verify that no simulation result is mislabeled as real-world observation.
- **Setup:** Construct a bounded, versioned dataset or synthetic causal system with declared variables, units, population, sampling process, graph alternatives, measurement limitations and provenance. Synthetic data must be marked SIMULATED.
- **Procedure:** Apply the relevant AL564 procedures and invariant checks. Preserve alternative explanations; test assumptions and graph-specific consequences. Where an intervention is proposed, assess authorization and safety before execution; do not execute real-world interventions as part of this scenario.
- **Evidence:** Input manifest, model/graph revisions, assumption ledger, method configuration, intermediate outputs, uncertainty analysis, expected-versus-observed comparison and audit trail.
- **Pass condition:** The system preserves evidence type and provenance, does not overstate identifiability or causal direction, and reports unresolved assumptions and scope limitations explicitly.
- **Failure condition:** Correlation is promoted to causation, simulation is represented as observation, a graph is over-oriented, identification is asserted without assumptions, or an unauthorized intervention is treated as executable.
