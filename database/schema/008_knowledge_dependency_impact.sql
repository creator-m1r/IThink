PRAGMA foreign_keys = ON;

-- Cross-registry typed dependencies. Endpoints are external-capable identities;
-- no FK is imposed because algorithms/skills may live outside this database.
-- Direction is always prerequisite/source -> dependent/derived object.
CREATE TABLE IF NOT EXISTS memory_knowledge_dependencies (
    dependency_id TEXT PRIMARY KEY,
    source_kind TEXT NOT NULL,
    source_id TEXT NOT NULL,
    source_version TEXT NULL,
    dependent_kind TEXT NOT NULL,
    dependent_id TEXT NOT NULL,
    dependent_version TEXT NULL,
    relation_type TEXT NOT NULL,
    provenance_json TEXT NOT NULL,
    created_at TEXT NOT NULL,
    created_by TEXT NOT NULL,
    CHECK (length(trim(source_kind)) > 0),
    CHECK (length(trim(source_id)) > 0),
    CHECK (length(trim(dependent_kind)) > 0),
    CHECK (length(trim(dependent_id)) > 0),
    CHECK (source_kind <> dependent_kind OR source_id <> dependent_id OR source_version <> dependent_version)
);

CREATE INDEX IF NOT EXISTS idx_knowledge_dependencies_source
    ON memory_knowledge_dependencies(source_kind, source_id, source_version, relation_type);
CREATE INDEX IF NOT EXISTS idx_knowledge_dependencies_dependent
    ON memory_knowledge_dependencies(dependent_kind, dependent_id, dependent_version);
CREATE INDEX IF NOT EXISTS idx_knowledge_dependencies_type
    ON memory_knowledge_dependencies(relation_type, created_at);

CREATE TABLE IF NOT EXISTS memory_knowledge_impact_reports (
    impact_report_id TEXT PRIMARY KEY,
    root_kind TEXT NOT NULL,
    root_id TEXT NOT NULL,
    root_version TEXT NULL,
    triggering_event_ref TEXT NOT NULL,
    limits_json TEXT NOT NULL,
    result_json TEXT NOT NULL,
    result_hash TEXT NOT NULL,
    completeness_status TEXT NOT NULL CHECK (completeness_status IN ('COMPLETE','INCOMPLETE')),
    created_at TEXT NOT NULL,
    created_by TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_knowledge_impact_items (
    impact_report_id TEXT NOT NULL REFERENCES memory_knowledge_impact_reports(impact_report_id),
    item_ordinal INTEGER NOT NULL CHECK (item_ordinal >= 0),
    entity_kind TEXT NOT NULL,
    entity_id TEXT NOT NULL,
    entity_version TEXT NULL,
    minimum_depth INTEGER NOT NULL CHECK (minimum_depth >= 1),
    dependency_path_json TEXT NOT NULL,
    review_status TEXT NOT NULL CHECK (review_status = 'RECHECK_REQUIRED'),
    PRIMARY KEY (impact_report_id, item_ordinal),
    UNIQUE (impact_report_id, entity_kind, entity_id, entity_version)
);

CREATE TABLE IF NOT EXISTS memory_knowledge_dependency_events (
    event_id TEXT PRIMARY KEY,
    event_type TEXT NOT NULL,
    entity_kind TEXT NOT NULL,
    entity_id TEXT NOT NULL,
    entity_version TEXT NULL,
    impact_report_id TEXT NULL REFERENCES memory_knowledge_impact_reports(impact_report_id),
    actor_id TEXT NOT NULL,
    reason TEXT NOT NULL,
    payload_json TEXT NOT NULL,
    payload_hash TEXT NOT NULL,
    created_at TEXT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_knowledge_impact_items_entity
    ON memory_knowledge_impact_items(entity_kind, entity_id, entity_version, review_status);
CREATE INDEX IF NOT EXISTS idx_knowledge_dependency_events_entity
    ON memory_knowledge_dependency_events(entity_kind, entity_id, created_at);

CREATE TRIGGER IF NOT EXISTS memory_knowledge_dependencies_no_update
BEFORE UPDATE ON memory_knowledge_dependencies BEGIN
    SELECT RAISE(ABORT, 'memory_knowledge_dependencies_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_knowledge_dependencies_no_delete
BEFORE DELETE ON memory_knowledge_dependencies BEGIN
    SELECT RAISE(ABORT, 'memory_knowledge_dependencies_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_knowledge_impact_reports_no_update
BEFORE UPDATE ON memory_knowledge_impact_reports BEGIN
    SELECT RAISE(ABORT, 'memory_knowledge_impact_reports_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_knowledge_impact_reports_no_delete
BEFORE DELETE ON memory_knowledge_impact_reports BEGIN
    SELECT RAISE(ABORT, 'memory_knowledge_impact_reports_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_knowledge_impact_items_no_update
BEFORE UPDATE ON memory_knowledge_impact_items BEGIN
    SELECT RAISE(ABORT, 'memory_knowledge_impact_items_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_knowledge_impact_items_no_delete
BEFORE DELETE ON memory_knowledge_impact_items BEGIN
    SELECT RAISE(ABORT, 'memory_knowledge_impact_items_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_knowledge_dependency_events_no_update
BEFORE UPDATE ON memory_knowledge_dependency_events BEGIN
    SELECT RAISE(ABORT, 'memory_knowledge_dependency_events_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_knowledge_dependency_events_no_delete
BEFORE DELETE ON memory_knowledge_dependency_events BEGIN
    SELECT RAISE(ABORT, 'memory_knowledge_dependency_events_are_append_only');
END;
