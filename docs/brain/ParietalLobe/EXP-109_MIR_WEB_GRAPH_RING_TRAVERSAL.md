# EXP-109 — Deterministic knowledge graph ring traversal port

**Source:** `creator-m1r/mir_web:Rita/brain/knowledge/world/RitaRings.php`  
**Source blob:** `545f2647feea0a6595af4520e3acd2e1b94419cb`  
**Target:** `AGI_php/src/Brain/ParietalLobe/KnowledgeGraphRingTraversal.php`  
**Status:** adapted code and local test authored; NOT_STARTED until executed.

## Ported operations

- `around(seeds, maxRing, budget)`: bounded breadth-first traversal with ring numbers, relation type, predecessor and forward/reverse direction.
- `out(node, relation)`: directional outgoing edges only.
- `nearest(node, predicate)`: nearest candidate and path.
- `analogy(node, relations)`: candidate with shared outgoing targets; this is a similarity signal, not proof of identity.

## Determinism and constraints

- Relation types not present in the versioned order map are ignored.
- Ordering is relation priority, forward before reverse, edge order, then target ID.
- The same edge snapshot and relation-order map yield the same traversal order.
- Budget bounds expanded nodes; seed nodes are always retained.
- Reverse traversal does not imply relation symmetry; it records `back=true`.
- No graph writes, relation creation, automatic entity merges or truth promotion occur.
- Caller must supply a source-filtered relation snapshot; this class does not decide which epistemic statuses are admissible.

## Local test

```bash
php AGI_php/tests/graph_ring_traversal.php
```

All scenarios remain NOT_STARTED until local execution. GitHub Actions must not be run.

## Local execution (2026-12-20)

`php AGI_php/tests/graph_ring_traversal.php` executed locally on PHP 8.5.10 and returned `PASS: MIR Web deterministic graph ring traversal.` (EXIT 0). This is a local run, not CI; GitHub Actions were not used.
