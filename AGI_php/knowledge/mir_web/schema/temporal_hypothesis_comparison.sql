-- IThink MIR Web temporal hypothesis comparison history.
-- SQLite migration. Apply only to the IThink database after explicit operator approval.
-- This migration never executes or imports source MIR Web SQL.

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS temporal_hypothesis_comparison (
    comparison_id TEXT PRIMARY KEY,
    comparison_format TEXT NOT NULL,
    comparison_sha256 TEXT NOT NULL CHECK (length(comparison_sha256) = 64),
    comparison_json TEXT NOT NULL,
    recorded_at TEXT NOT NULL,
    persistence_status TEXT NOT NULL DEFAULT 'RECORDED'
        CHECK (persistence_status = 'RECORDED')
);

CREATE TABLE IF NOT EXISTS temporal_hypothesis_comparison_snapshot (
    comparison_id TEXT NOT NULL,
    side TEXT NOT NULL CHECK (side IN ('LEFT', 'RIGHT')),
    hypothesis_id TEXT NOT NULL,
    snapshot_sha256 TEXT NOT NULL CHECK (length(snapshot_sha256) = 64),
    snapshot_json TEXT NOT NULL,
    PRIMARY KEY (comparison_id, side),
    UNIQUE (comparison_id, hypothesis_id),
    FOREIGN KEY (comparison_id)
        REFERENCES temporal_hypothesis_comparison(comparison_id)
        ON UPDATE RESTRICT ON DELETE RESTRICT
);

CREATE INDEX IF NOT EXISTS idx_temporal_comparison_snapshot_hypothesis
    ON temporal_hypothesis_comparison_snapshot(hypothesis_id);

CREATE TABLE IF NOT EXISTS temporal_hypothesis_comparison_evaluation (
    evaluation_id TEXT PRIMARY KEY,
    comparison_id TEXT NOT NULL,
    reviewer_ref TEXT NOT NULL,
    decision TEXT NOT NULL CHECK (
        decision IN (
            'SUPPORTS',
            'CHALLENGES',
            'NEEDS_MORE_EVIDENCE',
            'DEFERRED',
            'WITHDRAWN'
        )
    ),
    subject_hypothesis_id TEXT,
    rationale TEXT NOT NULL CHECK (length(trim(rationale)) > 0),
    evidence_refs_json TEXT NOT NULL,
    evaluation_sha256 TEXT NOT NULL CHECK (length(evaluation_sha256) = 64),
    recorded_at TEXT NOT NULL,
    FOREIGN KEY (comparison_id)
        REFERENCES temporal_hypothesis_comparison(comparison_id)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    FOREIGN KEY (comparison_id, subject_hypothesis_id)
        REFERENCES temporal_hypothesis_comparison_snapshot(comparison_id, hypothesis_id)
        ON UPDATE RESTRICT ON DELETE RESTRICT
);

CREATE INDEX IF NOT EXISTS idx_temporal_comparison_evaluation_history
    ON temporal_hypothesis_comparison_evaluation(comparison_id, recorded_at, evaluation_id);

-- Application-level append-only protection. Database administrators can still
-- replace schema objects; this is an integrity guard, not a cryptographic vault.
CREATE TRIGGER IF NOT EXISTS trg_temporal_comparison_no_update
BEFORE UPDATE ON temporal_hypothesis_comparison
BEGIN
    SELECT RAISE(ABORT, 'TEMPORAL_COMPARISON_IS_IMMUTABLE');
END;

CREATE TRIGGER IF NOT EXISTS trg_temporal_comparison_no_delete
BEFORE DELETE ON temporal_hypothesis_comparison
BEGIN
    SELECT RAISE(ABORT, 'TEMPORAL_COMPARISON_IS_IMMUTABLE');
END;

CREATE TRIGGER IF NOT EXISTS trg_temporal_comparison_snapshot_no_update
BEFORE UPDATE ON temporal_hypothesis_comparison_snapshot
BEGIN
    SELECT RAISE(ABORT, 'TEMPORAL_COMPARISON_SNAPSHOT_IS_IMMUTABLE');
END;

CREATE TRIGGER IF NOT EXISTS trg_temporal_comparison_snapshot_no_delete
BEFORE DELETE ON temporal_hypothesis_comparison_snapshot
BEGIN
    SELECT RAISE(ABORT, 'TEMPORAL_COMPARISON_SNAPSHOT_IS_IMMUTABLE');
END;

CREATE TRIGGER IF NOT EXISTS trg_temporal_comparison_evaluation_no_update
BEFORE UPDATE ON temporal_hypothesis_comparison_evaluation
BEGIN
    SELECT RAISE(ABORT, 'TEMPORAL_COMPARISON_EVALUATION_IS_APPEND_ONLY');
END;

CREATE TRIGGER IF NOT EXISTS trg_temporal_comparison_evaluation_no_delete
BEFORE DELETE ON temporal_hypothesis_comparison_evaluation
BEGIN
    SELECT RAISE(ABORT, 'TEMPORAL_COMPARISON_EVALUATION_IS_APPEND_ONLY');
END;
