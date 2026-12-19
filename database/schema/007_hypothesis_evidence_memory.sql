PRAGMA foreign_keys = ON;

-- ALG-LOGIC-004: append-only hypothesis/evidence history with a mutable current head.
CREATE TABLE IF NOT EXISTS memory_hypothesis_heads (
    hypothesis_id TEXT PRIMARY KEY,
    current_version INTEGER NOT NULL CHECK (current_version >= 1),
    lifecycle_status TEXT NOT NULL,
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL,
    created_by TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_hypothesis_versions (
    hypothesis_id TEXT NOT NULL REFERENCES memory_hypothesis_heads(hypothesis_id),
    version_no INTEGER NOT NULL CHECK (version_no >= 1),
    statement TEXT NOT NULL,
    formalization_json TEXT NOT NULL,
    scope_json TEXT NOT NULL,
    assumptions_json TEXT NOT NULL,
    predictions_json TEXT NOT NULL,
    falsifiers_json TEXT NOT NULL,
    content_json TEXT NOT NULL,
    content_hash TEXT NOT NULL,
    lifecycle_status TEXT NOT NULL,
    change_reason TEXT NOT NULL,
    created_at TEXT NOT NULL,
    created_by TEXT NOT NULL,
    PRIMARY KEY (hypothesis_id, version_no)
);

CREATE TABLE IF NOT EXISTS memory_hypothesis_evidence (
    evidence_id TEXT PRIMARY KEY,
    description TEXT NOT NULL,
    review_status TEXT NOT NULL CHECK (review_status IN ('VERIFIED','UNVERIFIED','REJECTED','DISPUTED','UNKNOWN')),
    observation_state TEXT NOT NULL CHECK (observation_state IN ('OBSERVED','NOT_OBSERVED_WITH_CAPABILITY','NOT_OBSERVED_WITHOUT_CAPABILITY','NOT_COLLECTED','UNKNOWN')),
    source_ref TEXT NULL,
    source_independence_group TEXT NULL,
    observed_at TEXT NULL,
    content_json TEXT NOT NULL,
    content_hash TEXT NOT NULL,
    created_at TEXT NOT NULL,
    created_by TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_hypothesis_evidence_links (
    link_id TEXT PRIMARY KEY,
    hypothesis_id TEXT NOT NULL,
    hypothesis_version INTEGER NOT NULL,
    evidence_id TEXT NOT NULL REFERENCES memory_hypothesis_evidence(evidence_id),
    relation TEXT NOT NULL CHECK (relation IN ('SUPPORTS','CONTRADICTS','NEUTRAL','UNKNOWN','NOT_APPLICABLE')),
    diagnosticity TEXT NOT NULL CHECK (diagnosticity IN ('HIGH','MEDIUM','LOW','UNKNOWN')),
    rationale TEXT NOT NULL,
    coder_id TEXT NOT NULL,
    created_at TEXT NOT NULL,
    FOREIGN KEY (hypothesis_id, hypothesis_version)
        REFERENCES memory_hypothesis_versions(hypothesis_id, version_no)
);

CREATE TABLE IF NOT EXISTS memory_hypothesis_matrix_snapshots (
    matrix_id TEXT NOT NULL,
    matrix_version TEXT NOT NULL,
    analysis_contract TEXT NOT NULL,
    content_json TEXT NOT NULL,
    content_hash TEXT NOT NULL,
    created_at TEXT NOT NULL,
    created_by TEXT NOT NULL,
    PRIMARY KEY (matrix_id, matrix_version)
);

CREATE TABLE IF NOT EXISTS memory_hypothesis_matrix_cells (
    cell_id TEXT PRIMARY KEY,
    matrix_id TEXT NOT NULL,
    matrix_version TEXT NOT NULL,
    hypothesis_id TEXT NOT NULL,
    hypothesis_version INTEGER NOT NULL,
    evidence_id TEXT NOT NULL REFERENCES memory_hypothesis_evidence(evidence_id),
    cell_status TEXT NOT NULL,
    assignments_json TEXT NOT NULL,
    created_at TEXT NOT NULL,
    FOREIGN KEY (matrix_id, matrix_version)
        REFERENCES memory_hypothesis_matrix_snapshots(matrix_id, matrix_version),
    FOREIGN KEY (hypothesis_id, hypothesis_version)
        REFERENCES memory_hypothesis_versions(hypothesis_id, version_no)
);

CREATE TABLE IF NOT EXISTS memory_hypothesis_events (
    event_id TEXT PRIMARY KEY,
    event_type TEXT NOT NULL,
    hypothesis_id TEXT NULL,
    hypothesis_version INTEGER NULL,
    evidence_id TEXT NULL,
    matrix_id TEXT NULL,
    matrix_version TEXT NULL,
    actor_id TEXT NOT NULL,
    reason TEXT NOT NULL,
    payload_json TEXT NOT NULL,
    payload_hash TEXT NOT NULL,
    created_at TEXT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_hypothesis_heads_status
    ON memory_hypothesis_heads(lifecycle_status, updated_at);
CREATE INDEX IF NOT EXISTS idx_hypothesis_versions_hash
    ON memory_hypothesis_versions(content_hash);
CREATE INDEX IF NOT EXISTS idx_hypothesis_evidence_review
    ON memory_hypothesis_evidence(review_status, observation_state);
CREATE INDEX IF NOT EXISTS idx_hypothesis_evidence_source_group
    ON memory_hypothesis_evidence(source_independence_group);
CREATE INDEX IF NOT EXISTS idx_hypothesis_links_hypothesis
    ON memory_hypothesis_evidence_links(hypothesis_id, hypothesis_version);
CREATE INDEX IF NOT EXISTS idx_hypothesis_links_evidence
    ON memory_hypothesis_evidence_links(evidence_id);
CREATE INDEX IF NOT EXISTS idx_hypothesis_matrix_cells_evidence
    ON memory_hypothesis_matrix_cells(evidence_id, matrix_id, matrix_version);

CREATE TRIGGER IF NOT EXISTS memory_hypothesis_versions_no_update
BEFORE UPDATE ON memory_hypothesis_versions BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_versions_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_versions_no_delete
BEFORE DELETE ON memory_hypothesis_versions BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_versions_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_evidence_no_update
BEFORE UPDATE ON memory_hypothesis_evidence BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_evidence_is_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_evidence_no_delete
BEFORE DELETE ON memory_hypothesis_evidence BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_evidence_is_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_evidence_links_no_update
BEFORE UPDATE ON memory_hypothesis_evidence_links BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_evidence_links_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_evidence_links_no_delete
BEFORE DELETE ON memory_hypothesis_evidence_links BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_evidence_links_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_matrix_snapshots_no_update
BEFORE UPDATE ON memory_hypothesis_matrix_snapshots BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_matrix_snapshots_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_matrix_snapshots_no_delete
BEFORE DELETE ON memory_hypothesis_matrix_snapshots BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_matrix_snapshots_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_matrix_cells_no_update
BEFORE UPDATE ON memory_hypothesis_matrix_cells BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_matrix_cells_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_matrix_cells_no_delete
BEFORE DELETE ON memory_hypothesis_matrix_cells BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_matrix_cells_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_events_no_update
BEFORE UPDATE ON memory_hypothesis_events BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_events_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_events_no_delete
BEFORE DELETE ON memory_hypothesis_events BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_events_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypothesis_heads_no_delete
BEFORE DELETE ON memory_hypothesis_heads BEGIN
    SELECT RAISE(ABORT, 'memory_hypothesis_heads_cannot_be_deleted');
END;
