PRAGMA foreign_keys = ON;

-- AL-182: append-only experiment event history.
-- The head row is a mutable compare-and-swap index; event rows are immutable.
-- Hash chaining detects ordinary row edits/reordering/truncation when compared
-- with the head. It is not a substitute for external signed checkpoints,
-- protected backups, access control, or independent storage.
CREATE TABLE IF NOT EXISTS memory_experiment_event_heads (
    experiment_id TEXT PRIMARY KEY,
    format_version INTEGER NOT NULL CHECK (format_version = 1),
    event_count INTEGER NOT NULL CHECK (event_count >= 1),
    head_hash TEXT NOT NULL CHECK (length(head_hash) = 64),
    hypothesis_ref_json TEXT NOT NULL,
    protocol_ref_json TEXT NOT NULL,
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_experiment_events (
    experiment_id TEXT NOT NULL REFERENCES memory_experiment_event_heads(experiment_id),
    sequence INTEGER NOT NULL CHECK (sequence >= 1),
    event_id TEXT NOT NULL UNIQUE,
    event_type TEXT NOT NULL,
    occurred_at TEXT NOT NULL,
    recorded_at TEXT NOT NULL,
    actor_id TEXT NOT NULL,
    previous_event_hash TEXT NOT NULL CHECK (length(previous_event_hash) = 64),
    event_hash TEXT NOT NULL CHECK (length(event_hash) = 64),
    event_json TEXT NOT NULL,
    PRIMARY KEY (experiment_id, sequence),
    UNIQUE (experiment_id, event_hash)
);

CREATE INDEX IF NOT EXISTS idx_experiment_events_type_time
    ON memory_experiment_events(event_type, occurred_at);
CREATE INDEX IF NOT EXISTS idx_experiment_events_actor_time
    ON memory_experiment_events(actor_id, recorded_at);

CREATE TRIGGER IF NOT EXISTS memory_experiment_events_no_update
BEFORE UPDATE ON memory_experiment_events BEGIN
    SELECT RAISE(ABORT, 'memory_experiment_events_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_experiment_events_no_delete
BEFORE DELETE ON memory_experiment_events BEGIN
    SELECT RAISE(ABORT, 'memory_experiment_events_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_experiment_heads_no_delete
BEFORE DELETE ON memory_experiment_event_heads BEGIN
    SELECT RAISE(ABORT, 'memory_experiment_event_heads_cannot_be_deleted');
END;
