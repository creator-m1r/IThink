-- AL-186.57 — MySQL 8.0+ / InnoDB migration proposal.
-- Apply through the project's migration runner after reviewing table naming,
-- SQL mode, collation, JSON support, and backup/rollback policy.
-- DDL is not transactional in MySQL: schema installation is a separate
-- deployment operation, never part of commitSnapshot().

CREATE TABLE ithink_knowledge_snapshots (
    snapshot_id VARCHAR(255) NOT NULL,
    model_id VARCHAR(128) NOT NULL,
    revision BIGINT UNSIGNED NOT NULL,
    parent_revision BIGINT UNSIGNED NULL,
    snapshot_json JSON NOT NULL,
    model_json JSON NOT NULL,
    dependency_index_json JSON NOT NULL,
    snapshot_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    model_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    index_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (snapshot_id),
    UNIQUE KEY uq_model_revision (model_id, revision),
    KEY ix_snapshot_parent (model_id, parent_revision)
) ENGINE=InnoDB;

CREATE TABLE ithink_knowledge_dependency_edges (
    snapshot_id VARCHAR(255) NOT NULL,
    premise_id VARCHAR(255) NOT NULL,
    conclusion_id VARCHAR(255) NOT NULL,
    rule_id VARCHAR(255) NOT NULL,
    PRIMARY KEY (snapshot_id, premise_id, conclusion_id, rule_id),
    KEY ix_edge_reverse (snapshot_id, premise_id),
    KEY ix_edge_conclusion (snapshot_id, conclusion_id),
    CONSTRAINT fk_knowledge_edge_snapshot
      FOREIGN KEY (snapshot_id)
      REFERENCES ithink_knowledge_snapshots(snapshot_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ithink_knowledge_snapshot_events (
    snapshot_id VARCHAR(255) NOT NULL,
    event_ordinal INT UNSIGNED NOT NULL,
    event_json JSON NOT NULL,
    PRIMARY KEY (snapshot_id, event_ordinal),
    CONSTRAINT fk_knowledge_event_snapshot
      FOREIGN KEY (snapshot_id)
      REFERENCES ithink_knowledge_snapshots(snapshot_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ithink_knowledge_model_heads (
    model_id VARCHAR(128) NOT NULL,
    current_revision BIGINT UNSIGNED NULL,
    current_snapshot_id VARCHAR(255) NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (model_id),
    CONSTRAINT fk_knowledge_head_snapshot
      FOREIGN KEY (current_snapshot_id)
      REFERENCES ithink_knowledge_snapshots(snapshot_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ithink_knowledge_snapshot_operations (
    operation_id VARCHAR(128) NOT NULL,
    model_id VARCHAR(128) NOT NULL,
    revision BIGINT UNSIGNED NOT NULL,
    operation_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    model_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    index_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    status ENUM('STARTED','COMMITTED','FAILED') NOT NULL,
    snapshot_id VARCHAR(255) NULL,
    failure_code VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    PRIMARY KEY (operation_id),
    KEY ix_operation_recovery (model_id, status, created_at),
    UNIQUE KEY uq_model_revision_operation (model_id, revision),
    CONSTRAINT fk_knowledge_operation_snapshot
      FOREIGN KEY (snapshot_id)
      REFERENCES ithink_knowledge_snapshots(snapshot_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;
