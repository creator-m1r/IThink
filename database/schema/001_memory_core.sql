PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS memory_schema_migrations (
    migration_id TEXT PRIMARY KEY,
    applied_at TEXT NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_namespaces (
    namespace_id INTEGER PRIMARY KEY AUTOINCREMENT,
    namespace_key TEXT NOT NULL UNIQUE,
    description TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_sources (
    source_id TEXT PRIMARY KEY,
    source_type TEXT NOT NULL,
    title TEXT NOT NULL,
    locator TEXT NOT NULL DEFAULT '',
    publisher TEXT NOT NULL DEFAULT '',
    published_at TEXT NULL,
    retrieved_at TEXT NOT NULL,
    content_hash TEXT NULL,
    metadata_json TEXT NOT NULL DEFAULT '{}'
);

CREATE TABLE IF NOT EXISTS memory_records (
    record_id TEXT PRIMARY KEY,
    namespace_id INTEGER NOT NULL REFERENCES memory_namespaces(namespace_id),
    record_type TEXT NOT NULL,
    logical_key TEXT NOT NULL,
    title TEXT NOT NULL,
    current_version INTEGER NOT NULL,
    lifecycle_status TEXT NOT NULL,
    created_at TEXT NOT NULL,
    created_by TEXT NOT NULL,
    UNIQUE(namespace_id, record_type, logical_key)
);

CREATE TABLE IF NOT EXISTS memory_record_versions (
    record_id TEXT NOT NULL REFERENCES memory_records(record_id),
    version_no INTEGER NOT NULL,
    content_json TEXT NOT NULL,
    content_hash TEXT NOT NULL,
    lifecycle_status TEXT NOT NULL,
    created_at TEXT NOT NULL,
    created_by TEXT NOT NULL,
    change_reason TEXT NOT NULL,
    PRIMARY KEY(record_id, version_no)
);

CREATE TABLE IF NOT EXISTS memory_concepts (
    record_id TEXT PRIMARY KEY REFERENCES memory_records(record_id),
    canonical_label TEXT NOT NULL,
    definition TEXT NOT NULL,
    language_code TEXT NOT NULL DEFAULT 'und'
);

CREATE TABLE IF NOT EXISTS memory_facts (
    record_id TEXT PRIMARY KEY REFERENCES memory_records(record_id),
    subject_key TEXT NOT NULL,
    predicate_key TEXT NOT NULL,
    object_json TEXT NOT NULL,
    truth_status TEXT NOT NULL DEFAULT 'unverified',
    valid_from TEXT NULL,
    valid_until TEXT NULL
);

CREATE TABLE IF NOT EXISTS memory_rules (
    record_id TEXT PRIMARY KEY REFERENCES memory_records(record_id),
    rule_expression TEXT NOT NULL,
    conditions_json TEXT NOT NULL,
    verification_status TEXT NOT NULL DEFAULT 'pending',
    scope_json TEXT NOT NULL DEFAULT '{}'
);

CREATE TABLE IF NOT EXISTS memory_algorithms (
    record_id TEXT PRIMARY KEY REFERENCES memory_records(record_id),
    algorithm_key TEXT NOT NULL UNIQUE,
    input_contract_json TEXT NOT NULL,
    operation_steps_json TEXT NOT NULL,
    output_contract_json TEXT NOT NULL,
    verification_status TEXT NOT NULL DEFAULT 'candidate'
);

CREATE TABLE IF NOT EXISTS memory_skills (
    record_id TEXT PRIMARY KEY REFERENCES memory_records(record_id),
    skill_key TEXT NOT NULL UNIQUE,
    skill_version TEXT NOT NULL,
    skill_spec_json TEXT NOT NULL,
    lifecycle_status TEXT NOT NULL DEFAULT 'candidate'
);

CREATE TABLE IF NOT EXISTS memory_relations (
    relation_id TEXT PRIMARY KEY,
    from_record_id TEXT NOT NULL REFERENCES memory_records(record_id),
    relation_type TEXT NOT NULL,
    to_record_id TEXT NOT NULL REFERENCES memory_records(record_id),
    context_json TEXT NOT NULL DEFAULT '{}',
    evidence_json TEXT NOT NULL DEFAULT '[]',
    created_at TEXT NOT NULL,
    created_by TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_record_sources (
    record_id TEXT NOT NULL REFERENCES memory_records(record_id),
    source_id TEXT NOT NULL REFERENCES memory_sources(source_id),
    source_role TEXT NOT NULL DEFAULT 'origin',
    PRIMARY KEY(record_id, source_id, source_role)
);

CREATE TABLE IF NOT EXISTS memory_evidence (
    evidence_id TEXT PRIMARY KEY,
    record_id TEXT NOT NULL REFERENCES memory_records(record_id),
    source_id TEXT NOT NULL REFERENCES memory_sources(source_id),
    evidence_type TEXT NOT NULL,
    excerpt TEXT NOT NULL DEFAULT '',
    locator TEXT NOT NULL DEFAULT '',
    assessment_status TEXT NOT NULL DEFAULT 'unassessed',
    metadata_json TEXT NOT NULL DEFAULT '{}',
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_episodes (
    episode_id TEXT PRIMARY KEY,
    tick_number INTEGER NULL,
    occurred_at TEXT NOT NULL,
    context_hash TEXT NOT NULL DEFAULT '',
    episode_status TEXT NOT NULL DEFAULT 'candidate',
    payload_json TEXT NOT NULL,
    content_hash TEXT NOT NULL,
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_observations (
    observation_id TEXT PRIMARY KEY,
    observed_at TEXT NOT NULL,
    observer_id TEXT NOT NULL,
    observation_type TEXT NOT NULL,
    subject_key TEXT NOT NULL,
    payload_json TEXT NOT NULL,
    source_id TEXT NULL REFERENCES memory_sources(source_id),
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_hypotheses (
    hypothesis_id TEXT PRIMARY KEY,
    record_id TEXT NULL REFERENCES memory_records(record_id),
    statement TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'candidate',
    confidence REAL NULL,
    context_json TEXT NOT NULL DEFAULT '{}',
    created_at TEXT NOT NULL,
    created_by TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_events (
    event_sequence INTEGER PRIMARY KEY AUTOINCREMENT,
    event_id TEXT NOT NULL UNIQUE,
    event_type TEXT NOT NULL,
    entity_type TEXT NOT NULL,
    entity_id TEXT NOT NULL,
    occurred_at TEXT NOT NULL,
    actor_id TEXT NOT NULL,
    reason TEXT NOT NULL,
    payload_json TEXT NOT NULL,
    payload_hash TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_episode_sources (
    episode_id TEXT NOT NULL REFERENCES memory_episodes(episode_id),
    source_id TEXT NOT NULL REFERENCES memory_sources(source_id),
    source_role TEXT NOT NULL DEFAULT 'origin',
    PRIMARY KEY(episode_id, source_id, source_role)
);

CREATE INDEX IF NOT EXISTS idx_memory_records_type_status
    ON memory_records(record_type, lifecycle_status);
CREATE INDEX IF NOT EXISTS idx_memory_records_title
    ON memory_records(title);
CREATE INDEX IF NOT EXISTS idx_memory_versions_hash
    ON memory_record_versions(content_hash);
CREATE INDEX IF NOT EXISTS idx_memory_relations_from
    ON memory_relations(from_record_id, relation_type);
CREATE INDEX IF NOT EXISTS idx_memory_relations_to
    ON memory_relations(to_record_id, relation_type);
CREATE INDEX IF NOT EXISTS idx_memory_episodes_time
    ON memory_episodes(occurred_at);
CREATE INDEX IF NOT EXISTS idx_memory_observations_subject
    ON memory_observations(subject_key, observed_at);
CREATE INDEX IF NOT EXISTS idx_memory_hypotheses_status
    ON memory_hypotheses(status);

CREATE TRIGGER IF NOT EXISTS memory_record_versions_no_update
BEFORE UPDATE ON memory_record_versions BEGIN
    SELECT RAISE(ABORT, 'memory_record_versions_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_record_versions_no_delete
BEFORE DELETE ON memory_record_versions BEGIN
    SELECT RAISE(ABORT, 'memory_record_versions_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_sources_no_update
BEFORE UPDATE ON memory_sources BEGIN
    SELECT RAISE(ABORT, 'memory_sources_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_sources_no_delete
BEFORE DELETE ON memory_sources BEGIN
    SELECT RAISE(ABORT, 'memory_sources_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_evidence_no_update
BEFORE UPDATE ON memory_evidence BEGIN
    SELECT RAISE(ABORT, 'memory_evidence_is_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_evidence_no_delete
BEFORE DELETE ON memory_evidence BEGIN
    SELECT RAISE(ABORT, 'memory_evidence_is_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_episodes_no_update
BEFORE UPDATE ON memory_episodes BEGIN
    SELECT RAISE(ABORT, 'memory_episodes_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_episodes_no_delete
BEFORE DELETE ON memory_episodes BEGIN
    SELECT RAISE(ABORT, 'memory_episodes_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_events_no_update
BEFORE UPDATE ON memory_events BEGIN
    SELECT RAISE(ABORT, 'memory_events_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_events_no_delete
BEFORE DELETE ON memory_events BEGIN
    SELECT RAISE(ABORT, 'memory_events_are_append_only');
END;

CREATE TRIGGER IF NOT EXISTS memory_relations_no_update
BEFORE UPDATE ON memory_relations BEGIN
    SELECT RAISE(ABORT, 'memory_relations_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_relations_no_delete
BEFORE DELETE ON memory_relations BEGIN
    SELECT RAISE(ABORT, 'memory_relations_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_observations_no_update
BEFORE UPDATE ON memory_observations BEGIN
    SELECT RAISE(ABORT, 'memory_observations_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_observations_no_delete
BEFORE DELETE ON memory_observations BEGIN
    SELECT RAISE(ABORT, 'memory_observations_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypotheses_no_update
BEFORE UPDATE ON memory_hypotheses BEGIN
    SELECT RAISE(ABORT, 'memory_hypotheses_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_hypotheses_no_delete
BEFORE DELETE ON memory_hypotheses BEGIN
    SELECT RAISE(ABORT, 'memory_hypotheses_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_records_no_delete
BEFORE DELETE ON memory_records BEGIN
    SELECT RAISE(ABORT, 'memory_records_cannot_be_deleted');
END;

CREATE TRIGGER IF NOT EXISTS memory_record_sources_no_update
BEFORE UPDATE ON memory_record_sources BEGIN
    SELECT RAISE(ABORT, 'memory_record_sources_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_record_sources_no_delete
BEFORE DELETE ON memory_record_sources BEGIN
    SELECT RAISE(ABORT, 'memory_record_sources_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_episode_sources_no_update
BEFORE UPDATE ON memory_episode_sources BEGIN
    SELECT RAISE(ABORT, 'memory_episode_sources_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_episode_sources_no_delete
BEFORE DELETE ON memory_episode_sources BEGIN
    SELECT RAISE(ABORT, 'memory_episode_sources_are_append_only');
END;
