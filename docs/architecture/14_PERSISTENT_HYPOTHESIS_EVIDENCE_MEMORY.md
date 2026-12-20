# ALG-LOGIC-004 — Persistent Hypothesis and Evidence Memory

**Version:** 1.0.0  
**Status:** Implementation published; local validation NOT_STARTED.  
**Runtime:** PHP 8.1+, PDO SQLite.  
**Memory contract:** Existing IThink SQL MemoryDatabase; no parallel database or hard-coded knowledge catalogue.

## 1. Purpose

Persist the complete lifecycle of competing hypotheses, immutable revisions, atomic evidence, reviewer-coded evidence links, and reproducible ACH matrix snapshots. This is a typed extension of the existing SQL memory schema and complements AL-AR04-073/074, AL-AR04-050, AL-AR04-231 and ALG-LOGIC-003.

This implementation does not replace the generic memory records, historical knowledge graph, evidence governance, or the normative long-term-memory fabric. It supplies a bounded, concrete persistence slice for the current hypothesis/evidence workflow.

## 2. Storage model

Migration: `database/schema/007_hypothesis_evidence_memory.sql`.

- `memory_hypothesis_heads`: one mutable current pointer per stable hypothesis ID; current version and explicitly assigned lifecycle status.
- `memory_hypothesis_versions`: immutable full content snapshots, numbered consecutively and carrying canonical JSON and SHA-256.
- `memory_hypothesis_evidence`: immutable atomic evidence payloads, review status, observation state, source reference, declared source-independence group and hash.
- `memory_hypothesis_evidence_links`: immutable relation between one exact hypothesis version and one evidence record, including relation, diagnosticity, rationale, coder and time.
- `memory_hypothesis_matrix_snapshots`: immutable complete analyzer reports keyed by matrix ID and deterministic matrix version.
- `memory_hypothesis_matrix_cells`: immutable normalized cells referencing exact hypothesis versions and evidence IDs.
- `memory_hypothesis_events`: append-only audit events for registration, revision, evidence recording, linking and matrix persistence.

The existing generic `memory_records` and `memory_record_versions` remain available for other knowledge types. This migration does not rename, delete, rewrite or migrate existing rows.

## 3. Version and transaction rules

A new hypothesis begins at version 1. Revision requires the caller's expected current version. If the stored head differs, the repository rejects the stale write; it never silently overwrites another revision. A successful revision inserts a new immutable version and advances the current pointer in one SQLite transaction.

Every version stores the entire supplied hypothesis payload, not a patch. Earlier versions remain queryable. Restoring an earlier state appends a new version containing that historical content; it never moves the current pointer backwards or erases intervening versions. Lifecycle status changes are explicit and audited. `FALSIFIED`, `SUPERSEDED` and `ARCHIVED` are labels supplied by an authorized caller; the repository does not infer or assign them from evidence counts.

Evidence records, links, matrix snapshots, matrix cells and audit events are append-only. SQL triggers reject UPDATE/DELETE on immutable tables. The current head is intentionally mutable; its pointer is updated only inside the revision transaction. Database-file administrators remain outside trigger-level protection.

## 4. Evidence semantics

Evidence review states: `VERIFIED`, `UNVERIFIED`, `REJECTED`, `DISPUTED`, `UNKNOWN`.

Observation states: `OBSERVED`, `NOT_OBSERVED_WITH_CAPABILITY`, `NOT_OBSERVED_WITHOUT_CAPABILITY`, `NOT_COLLECTED`, `UNKNOWN`.

Hypothesis evidence relations: `SUPPORTS`, `CONTRADICTS`, `NEUTRAL`, `UNKNOWN`, `NOT_APPLICABLE`.

The repository does not convert missing or unobserved evidence into negative evidence. A link is a recorded assessment by a named coder, not a truth proof. Evidence provenance and reviewer rationale are retained.

## 5. Matrix snapshot contract

Only reports with `analysis_contract=AL-AR04-231` are accepted. The complete report is stored, along with one row per evidence/hypothesis cell. Each cell points to an exact hypothesis version and a registered evidence ID. A missing coding cell is stored as a cell with its original status and empty assignments; it is not discarded.

A matrix snapshot is immutable and identified by the analyzer's deterministic `matrix_version`. Re-running the same input can reuse the same matrix version only under a distinct matrix ID; duplicate (matrix ID, version) is rejected to prevent rewriting history.

## 6. API

`IThink\AgiPhp\Memory\HypothesisMemoryRepository` methods:

- `registerHypothesis(content, actor, reason, status='CANDIDATE')`
- `reviseHypothesis(id, expectedCurrentVersion, content, reason, actor, status=null)`
- `recordEvidence(evidence, actor)`
- `linkEvidence(linkId, hypothesisId, version, evidenceId, relation, diagnosticity, rationale, coderId, actor)`
- `storeMatrixSnapshot(matrixId, analyzerReport, actor)`
- `getHypothesis(id, version=null)`, `getHypothesisHistory(id)`, `listHypotheses(status=null, limit=500)`
- `restoreHypothesisVersion(id, sourceVersion, expectedCurrentVersion, reason, actor)` — appends a new version copied from an earlier snapshot; it never rewinds or deletes history.
- `getEvidence(id)`, `getEvidenceLinks(hypothesisId, version=null)`, `getMatrixSnapshot(matrixId, matrixVersion)`

All writes use prepared statements. Hypothesis revision, evidence linking and matrix persistence use explicit transactions. Knowledge payloads are SQL data; PHP stores only schema, operations and invariants.

## 7. Integrity and limitations

- Canonical JSON key ordering and SHA-256 content hashes support integrity comparison; they do not prove truth or source authenticity.
- Foreign keys prevent links to missing hypothesis versions/evidence records.
- Optimistic version checks prevent lost updates between concurrent reviewers.
- Append-only triggers preserve revision and evidence history against ordinary SQL UPDATE/DELETE.
- IDs, actor identity, timestamps and review statuses are caller-supplied; this component does not authenticate callers or sign records.
- SQLite is the implemented driver; this does not claim PostgreSQL/MySQL compatibility.
- Retention, privacy/ACL, source authenticity, legal deletion/hold, encryption-at-rest, backup and restore policy remain governed by the wider memory fabric.
- No autonomous hypothesis promotion, automatic falsification, external acquisition or real-world action is authorized.

## 8. Integration

```php
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\HypothesisMemoryRepository;

$pdo = MemoryDatabase::connectFromConfig();
$memory = new MemoryDatabase($pdo);
$memory->installSchema();

$hypotheses = new HypothesisMemoryRepository($pdo);
$hypotheses->registerHypothesis([
    'hypothesis_id' => 'H-A',
    'statement' => 'Mechanism A explains the measured change',
    'formalization' => [],
    'scope' => ['system' => 'test-rig-1'],
    'assumptions' => ['sensor calibration is valid'],
    'predictions' => ['signal rises under condition X'],
    'falsifiers' => ['signal remains unchanged under condition X'],
], 'reviewer-1', 'initial registration');

$historicalVersionOne = $hypotheses->getHypothesis('H-A', 1);
```

The example is illustrative. It is not a real observation or a claim that the database has been initialized in this repository environment.
