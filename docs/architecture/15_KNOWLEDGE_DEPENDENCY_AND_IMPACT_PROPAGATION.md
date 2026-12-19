# ALG-LOGIC-005 — Knowledge Dependency and Impact Propagation

**Contract:** AL-AR04-005  
**Implementation status:** PHP analyzer + SQLite persistence added; manual validation pending.  
**Purpose:** determine which explicit knowledge objects depend on a changed, withdrawn, superseded or otherwise review-triggering object.

## 1. Problem and boundary

A knowledge base is not a flat list. A source may support a hypothesis; a hypothesis may support a conclusion; a conclusion may be used by an algorithm; an algorithm may be required by a skill; and a decision may rely on any of these objects. A change to an upstream object can therefore require review of multiple downstream objects.

This component computes the *declared dependency impact*. It does not decide whether the root object is actually false, invalid, malicious, obsolete or unusable. It does not silently rewrite dependent knowledge, delete it, change lifecycle status, disable an algorithm, revoke a skill, or reverse a decision.

The implementation is a deterministic research component, not a claim that IThink has achieved AGI.

## 2. Memory placement

The PHP implementation contains operations and invariants only. Dependency records, entity identifiers, version references, provenance, report snapshots and review events are stored in SQL.

Migration: `database/schema/008_knowledge_dependency_impact.sql`.

The generic `memory_relations` table is intentionally not reused. It requires both endpoints to be `memory_records`; the versioned hypothesis/evidence store and external algorithm/skill registries do not satisfy that restriction. The new graph therefore uses typed stable identities without foreign keys to external registries. This is deliberate federation, not permission to invent missing entities.

## 3. Edge direction and identity

Every edge has one fixed direction:

`source/prerequisite -> dependent/derived object`

An edge stores:
- `dependency_id`: globally stable edge identity;
- `source_kind`, `source_id`, optional `source_version`;
- `dependent_kind`, `dependent_id`, optional `dependent_version`;
- `relation_type`: explicit relation vocabulary key;
- `provenance`: caller-supplied evidence/reviewer/locator/context data;
- actor and creation time.

Suggested relation vocabulary (these are data values, not hardcoded knowledge):
- `EVIDENCE_SUPPORTS_HYPOTHESIS`
- `HYPOTHESIS_SUPPORTS_CONCLUSION`
- `CONCLUSION_USED_BY_ALGORITHM`
- `ALGORITHM_REQUIRED_BY_SKILL`
- `KNOWLEDGE_USED_BY_DECISION`
- `SOURCE_GROUNDS_RULE`
- `MODEL_PARAMETER_DERIVED_FROM`

Callers must register only relations that have been explicitly established and reviewed. The analyzer never infers an edge from text similarity, naming, chronology or co-occurrence.

Version matching is exact. A versioned root traverses only edges whose source version exactly matches that root version. A null version means an unversioned identity; it is not a wildcard. This prevents a review of one historical hypothesis version from silently traversing links to another version.

## 4. Analyzer contract

Class: `IThink\AgiPhp\Analysis\KnowledgeDependencyImpactAnalyzer`

Method:

```php
$report = (new KnowledgeDependencyImpactAnalyzer())->analyze(
    'evidence',
    'E-17',
    null,
    $explicitEdges,
    ['max_depth' => 32, 'max_nodes' => 1000, 'max_edges' => 5000]
);
```

Bounds:
- `max_depth`: 1..256, default 32;
- `max_nodes`: 1..100000, default 1000;
- `max_edges`: 1..500000, default 5000.

The traversal is breadth-first. Outgoing edges and report items are ordered deterministically. Each reachable dependent is emitted once at its minimum depth, with a complete edge/entity provenance path. Revisiting an entity is recorded as a cycle encounter and does not recurse indefinitely.

If any bound prevents exploration of a reachable edge or node, `completeness_status` is `INCOMPLETE` and `truncation_reasons` identifies the bound. A partial result must never be presented as a complete impact inventory.

The root is not included in the dependent items. The root is depth zero; the first dependent is depth one.

## 5. Persistence and audit

Class: `IThink\AgiPhp\Memory\KnowledgeDependencyRepository`

- `addDependency()` appends an immutable typed edge and audit event.
- `analyzeAndStoreImpact()` computes a report and atomically persists its report, ordered items and review-needed events.
- `getImpactReport()` retrieves the immutable report and its ordered items.

Each report includes root identity/version, triggering event reference, explicit limits, full deterministic result JSON, SHA-256 hash, completeness status, timestamp and actor. The triggering event reference is caller-supplied; this component does not pretend to own source-withdrawal or evidence-review workflows.

Each impacted item is stored as `RECHECK_REQUIRED`. This is a review queue entry, not a change to the entity's lifecycle status. Multiple reports may legitimately contain the same entity because each report has a distinct root/event context.

## 6. Revalidation lifecycle

The impact engine stops at review scheduling. A separate authorized review process must:
1. open the exact entity version and the complete dependency path;
2. inspect the changed root and any replacement/independent evidence;
3. record the reviewer, time, reason, sources, result and exact entity version;
4. create a new knowledge version or a separate review decision when justified;
5. preserve the original report and every previous review event.

A recheck may conclude that the dependent remains valid, requires revision, is superseded, or cannot yet be assessed. No outcome is inferred from absence of a source alone.

## 7. Failure and uncertainty semantics

- Missing edges mean “no dependency declared in this graph”, not “no real dependency exists”.
- An external identifier is not validated against its owning registry by this schema.
- A cycle is reported, not automatically treated as an error or proof of inconsistency.
- Duplicate semantic edges with different IDs remain distinct provenance claims.
- The traversal is not a probabilistic influence model and does not estimate confidence.
- The graph snapshot is only as complete as its explicit edge registry and supplied limits.
- A root event can be a source correction, evidence review, hypothesis revision, algorithm revision, skill revision or decision audit; the caller must identify it.

## 8. Safety and execution boundary

No real-world action is triggered. A dependent algorithm or skill is not disabled or executed by this analysis. An impact report is advisory evidence for a human/authorized governance process. The analyzer does not provide operational military targeting, weapon, force deployment or attack-planning logic.

## 9. Validation contract

Manual scenarios are specified in `docs/experiments/105_KNOWLEDGE_DEPENDENCY_IMPACT_VALIDATION_PLAN.md`. Until they are executed and independently reviewed, the implementation remains research code with validation status `NOT_STARTED`.

GitHub Actions are prohibited by the repository's owner instruction unless the owner explicitly changes that instruction. Do not create, trigger or rely on CI workflows for this validation.
