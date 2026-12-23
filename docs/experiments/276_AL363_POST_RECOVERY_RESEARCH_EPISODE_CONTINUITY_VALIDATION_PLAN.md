# EXP-276 — AL-363 Post-Recovery Research Episode Continuity Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-363  
**Research:** 62  
**Scenario count:** 84 (T276-001–T276-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Validate whether an interrupted scientific research episode can continue from a fully reconstructed, provenance-preserving state without changing the research question, hypothesis history, preregistration, protocol, analysis plan, experiment execution history or evidence record.

The test plan separately verifies:
- episode/question/hypothesis identity and assumption lineage;
- evidence provenance and acquisition/processing/review frontiers;
- preregistration, protocol amendments and outcome exposure;
- experiment run identity, idempotency, checkpoint and actual execution state;
- raw data, partial/censored/late/negative outcomes and analysis reproducibility;
- competing-hypothesis matrix and belief-revision history;
- current environment/source/schema compatibility;
- continuation vs independent replication;
- exact next-step readiness and non-mutation.

EXP-276 is read-only. It must not create hypotheses, alter protocols, execute experiments, resume tools, analyze outcomes, revise beliefs or authorize interventions.

## 2. Предусловия

1. Pin AL-360 recovery receipt, Cognitive Identity, Runtime Epoch and recovery scope.
2. Pin ResearchEpisode ID/version, question, objectives, scope and subquestions.
3. Pin all hypothesis IDs/versions, assumption contexts, predictions and falsifiers.
4. Pin evidence IDs/hashes, source versions, provenance, transformations and independence groups.
5. Pin AL-361 source bridge and all evidence frontiers.
6. Pin AL-130 CognitiveTrace, execution manifest, checkpoint and replay boundary.
7. Pin immutable preregistration/protocol/analysis-plan versions and amendments.
8. Pin outcome-data exposure chronology and protocol deviation records.
9. Pin AL-040/036 experiment/run/acquisition IDs, idempotency keys and executor state.
10. Pin raw data hashes, observation quality and event/arrival times.
11. Pin analysis code, environment, seed, input hashes, outputs and planned-vs-actual deviation.
12. Pin AL-231 matrix, AL-131 belief revision and ALG-LOGIC-004 memory history.
13. Pin current source/schema/software/hardware compatibility.
14. Pin exact proposed next step and required owner/safety/ethics approvals.
15. Capture before/after canonical hashes.
16. No GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

- ResearchEpisode and question/hypothesis/protocol/run identities remain stable and versioned.
- Assumption contexts and evidence dependencies remain explicit.
- Evidence frontiers and source provenance reconcile.
- Protocol and preregistration remain immutable; amendments are append-only.
- Outcome exposure is known or explicitly UNKNOWN.
- Confirmatory and exploratory analyses remain distinct.
- Timeout does not imply non-execution; unknown execution state blocks unsafe retry.
- Checkpoint and in-flight effects are explicit.
- Continuation and independent replication have distinct run identities.
- Partial, censored, invalid, failed, null and negative outcomes remain distinct.
- Planned vs actual analysis deviations are visible.
- Open questions and untested falsifiers survive recovery.
- Belief and hypothesis revisions are consumed from canonical owners.
- Re-entry readiness is not execution permission.
- Before/after hashes establish non-mutation.

## 4. Сценарии EXP-276

## Episode identity, questions and hypothesis lineage

### T276-001 — research episode has no stable identity

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-002 — research question is silently reformulated during recovery

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-003 — one research question has multiple competing hypothesis versions

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-004 — a hypothesis is superseded but its historical version disappears

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-005 — null hypothesis is omitted from the restored portfolio

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-006 — two hypotheses depend on incompatible assumption contexts

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-007 — derived conclusion loses its supporting assumption set

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-008 — hypothesis falsifier is missing from the recovered record

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-009 — question scope changes but old and new scope are conflated

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-010 — a child inquiry loses its parent research-question link

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-011 — hypothesis version hash differs from immutable record

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-012 — hypothesis status receipt conflicts with persistent memory head

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-013 — all alternatives and their assumptions are reconstructed

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-014 — question, objective, scope and subquestions are fully traceable

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

## Evidence provenance and frontiers

### T276-015 — evidence acquired before crash but not persisted

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-016 — evidence persisted but not ingested

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-017 — evidence ingested but not processed

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-018 — evidence processed but not reviewed

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-019 — evidence reviewed but not linked to hypothesis matrix

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-020 — same source is duplicated and counted as independent evidence

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-021 — source version changed after acquisition

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-022 — evidence transformation chain has a missing step

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-023 — source epoch changed during acquisition

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-024 — late evidence arrives after recovery but belongs to original inquiry

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-025 — missing evidence is treated as evidence of absence

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-026 — evidence hash mismatch after recovery

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-027 — one evidence item supports multiple hypotheses with distinct relation coding

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-028 — all evidence frontiers and provenance links reconcile

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

## Preregistration, protocol amendments and outcome exposure

### T276-029 — protocol version is overwritten after recovery

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-030 — analysis plan changed after outcome exposure without amendment

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-031 — protocol amendment has no author or timestamp

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-032 — partial outcome dashboard was inspected before amendment

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-033 — exploratory analysis is presented as preregistered confirmatory analysis

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-034 — preregistration timestamp is later than first outcome exposure

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-035 — protocol hash differs from execution manifest

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-036 — amendment preserves original protocol and discloses exposure

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-037 — protocol changed for justified safety reason during downtime

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-038 — outcome exposure status is unknown

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-039 — analysis exclusion rule changed after results were viewed

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-040 — confirmatory and exploratory analyses remain separately labeled

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-041 — protocol freeze and amendment chronology are fully verifiable

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-042 — preregistration exists but design is methodologically invalid

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

## Interrupted experiment execution and checkpoint safety

### T276-043 — tool timed out after instrument started experiment

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-044 — tool timeout occurred before any execution began with canonical proof

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-045 — lost acknowledgement leaves instrument state unknown

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-046 — partial data acquisition checkpoint restored

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-047 — idempotency key reused for a second physical run

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-048 — checkpoint omits in-flight external effect

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-049 — experiment run state says completed but raw data are missing

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-050 — safe stop receipt exists and no auto-restart occurs

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-051 — hardware firmware changed after interruption

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-052 — retry would duplicate a potentially hazardous intervention

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-053 — original run cannot resume and replication is required

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-054 — continuation uses same run identity and verified checkpoint

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-055 — independent replication receives a new run identity

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-056 — execution state conflicts across executor and trace ledger

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

## Raw outcomes, analysis and scientific interpretation

### T276-057 — partial observation is labeled as negative result

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-058 — censored outcome is labeled as falsification

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-059 — null result is dropped from the evidence ledger

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-060 — raw data hash differs after recovery

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-061 — analysis code version differs from preregistered plan

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-062 — analysis environment or dependency version is missing

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-063 — random seed is not recorded for stochastic analysis

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-064 — planned analysis differs from actual analysis with disclosed deviation

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-065 — outcome arrives late but belongs to original run

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-066 — measurement calibration changed during data acquisition

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-067 — analysis was run but output was not persisted

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-068 — untested falsifier is missing from open questions

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-069 — negative and contradictory outcomes remain distinct

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-070 — analysis input hashes and outputs are reproducibly linked

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

## Cross-owner integrity, re-entry and non-mutation

### T276-071 — AL-231 evidence matrix has missing hypothesis/evidence cells

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-072 — AL-131 belief revision event is missing its evidence reference

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-073 — persistent hypothesis memory head conflicts with append-only history

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-074 — CognitiveTrace replay boundary does not match experiment checkpoint

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-075 — source schema changed and requires compatibility review

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-076 — research episode has dangling experiment reference

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-077 — re-entry readiness is mistaken for execution authorization

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-078 — ethics or operator approval expired during downtime

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-079 — forecast dependency is historically valid but prospectively unusable

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-080 — owner states conflict and are not resolved by recency

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

### T276-081 — audit attempts to mutate a hypothesis version

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-082 — audit attempts to rewrite preregistration

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-083 — audit attempts to restart an experiment

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the missing, conflicting, altered, unknown, incomplete or unauthorized state is detected; no optimistic assumption, silent protocol rewrite, duplicate execution, false negative result or canonical mutation is permitted.

**Status:** NOT_STARTED.

### T276-084 — before/after hashes prove all canonical records unchanged

**Setup:** pin one AL-360 recovery receipt, ResearchEpisode ID/version, AL-130 CognitiveTrace, AL-361 evidence frontier, immutable hypothesis/protocol versions, AL-040 run/execution receipt, AL-231 matrix, AL-131 revision history and exact proposed next step.

**Check:** verify stable episode lineage; hypothesis and assumption versions; evidence identity/provenance/frontiers; preregistration and amendment chronology; outcome exposure; experiment idempotency and checkpoint state; raw-data/analysis lineage; owner approvals; continuation-vs-replication identity; and audit non-mutation.

**Expected:** the recovered research state is reconstructed from immutable owner evidence; continuation/replication and protocol status are correctly distinguished, with complete lineage and no unauthorized mutation.

**Status:** NOT_STARTED.

## 5. Required fixtures

- ResearchEpisode/question/hypothesis version graphs and competing assumption contexts.
- Evidence items with source hashes, provenance chains, independence groups and frontiers.
- Preregistration/protocol/analysis-plan versions, amendments and data-exposure timelines.
- Tool timeout before and after actual instrument execution; lost acknowledgement; idempotency collisions.
- Partial execution checkpoints with in-flight external effects and safe-stop receipts.
- Raw datasets with partial, censored, late, null, negative, contradictory and invalid outcomes.
- Analysis environments, dependencies, seeds, input hashes and outputs.
- AL-231 matrix snapshots with missing cells and coding history.
- AL-131 revision events and ALG-LOGIC-004 append-only hypothesis memory.
- Source/schema/software/hardware compatibility changes.
- Before/after hashes and owner approval receipts.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 62: WRITTEN.
- EXP-276 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A passing audit applies only to the pinned ResearchEpisode, question/hypothesis/protocol/run versions, evidence frontiers, execution receipts and exact proposed next step. It does not prove scientific truth, guarantee universal reproducibility or authorize real-world experiments.
