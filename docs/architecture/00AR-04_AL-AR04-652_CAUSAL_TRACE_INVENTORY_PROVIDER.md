# AL-AR04-652 — Causal World and Execution Trace Inventory Provider

**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.  
**Domain:** `causal_trace_store`.  
**Scope:** read-only projection of injected in-process `CausalWorldModel` and `ExecutionTraceRecorder` objects. No persistent trace repository was identified in the inspected source.

## Source model

`CausalWorldModel` holds ten separately typed collections: entities, state snapshots, state variables, process models, event records, causal relations, constraints, observation models, counterfactual scenarios and forecasts. Its record classes expose `toArray()` projections. The engine previously had registration methods but no unified inventory projection.

`ExecutionTraceRecorder` is an immutable record with ordered events, state transitions, branch decisions, tool-call results, resource samples, timeout/cancellation status, output digest, postcondition evaluation, errors, verification records and an explicit completeness status.

## Added snapshot contract

`CausalWorldModel::inventorySnapshot()` serializes each registered collection through the record's own `toArray()`. It preserves insertion order and does not infer temporal order from registration order. A missing serializer or malformed serialized record fails closed with a LogicException.

## Provider algorithm

1. Validate positive source revision and hard limit 1..10,000.
2. Validate every injected trace is an ExecutionTraceRecorder and that the collection is a list.
3. Read the ten world-model collections and serialize injected execution traces.
4. Enumerate collections in a fixed documented order under one shared total limit. Report available and enumerated counts for each collection; truncation is explicit.
5. Preserve event observation status and causal-attribution status independently.
6. Preserve each causal relation's evidence class, mechanism reference, confounders, mediators, effect modifiers, identification assumptions, uncertainty, validity domain and competing graph alternatives.
7. Preserve trace event order, branch decisions, tool results, state transitions and trace completeness status without translating execution order into causal proof.
8. Compute evidence-class and attribution-status counts from the enumerated records, not from assumptions.
9. Hash a canonical manifest bound to the coordinator-supplied revision.
10. Emit zero graph nodes/edges: record registration alone does not establish immutable endpoint identity, edge provenance or a uniquely identified causal graph.

## Epistemic distinctions

- Event time ordering is not causality.
- An observed event remains distinct from estimated, simulated or predicted states.
- An observational association remains an association unless identification assumptions and evidence justify a causal interpretation.
- A trace marked COMPLETE describes trace completeness according to its recorder contract; it does not prove that the underlying action succeeded in the external world.
- Counterfactual scenarios and forecasts remain model outputs, not observations.
- Alternative admissible graphs are preserved as record fields rather than collapsed into a single graph.

## Completeness and safety

- `enumeration_complete` means all records in the injected objects fit under the shared limit.
- `coverage_complete` is always false because these are in-process sources, not a durable registry.
- `historical_completeness=NOT_ESTABLISHED`.
- Empty injected sources are not evidence that the full causal/trace domain is empty.
- Provider is read-only; it does not register records, execute tools, replay traces, update models, perform interventions or authorize recovery.
- Checkpoint revision binding is coordinator-asserted and is not cross-store atomic.

## Gateway integration

`UnifiedMemoryGateway` accepts optional fifth and sixth constructor dependencies: `?CausalWorldModel` and `list<ExecutionTraceRecorder>`. Existing constructor calls remain valid. The provider is registered if either source is supplied. The coordinator continues to report other missing required domains.

## Validation

The standalone test contains 28 assertions for source preservation, event attribution, evidence classes, identification assumptions, alternative graphs, execution ordering, branch decisions, completeness statuses, shared truncation, read-only behavior, type rejection and coordinator integration.

Local commands (not executed):
- php -l src/CausalWorldModel.php
- php -l src/Memory/CausalTraceInventoryProvider.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al652_causal_trace_inventory_provider.php
- php tests/al652_causal_trace_inventory_provider.php

No GitHub Actions workflow is invoked.
