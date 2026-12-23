-- AL-186.63 — transactional DAG repository journal and node metadata.
-- Requires AL-186.62 migration 059 and MySQL 8.0+ / InnoDB.
-- Proposal only; DDL is not executed by PHP.

ALTER TABLE ithink_knowledge_history_nodes
    ADD COLUMN node_metadata_json LONGTEXT NULL AFTER node_fingerprint;

-- Backfill pre-AL-186.63 nodes before enforcing NOT NULL.
UPDATE ithink_knowledge_history_nodes SET node_metadata_json='{}' WHERE node_metadata_json IS NULL;
ALTER TABLE ithink_knowledge_history_nodes
    MODIFY COLUMN node_metadata_json LONGTEXT NOT NULL;

ALTER TABLE ithink_knowledge_history_changes
    ADD COLUMN change_metadata_json LONGTEXT NULL AFTER resolution_kind;
UPDATE ithink_knowledge_history_changes SET change_metadata_json='{}' WHERE change_metadata_json IS NULL;
ALTER TABLE ithink_knowledge_history_changes
    MODIFY COLUMN change_metadata_json LONGTEXT NOT NULL;

CREATE TABLE ithink_knowledge_dag_models (
    model_id VARCHAR(128) NOT NULL,
    root_node_id VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (model_id),
    CONSTRAINT fk_dag_model_root FOREIGN KEY (model_id,root_node_id)
      REFERENCES ithink_knowledge_history_nodes(model_id,node_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ithink_knowledge_dag_operations (
    operation_id VARCHAR(128) NOT NULL,
    model_id VARCHAR(128) NOT NULL,
    branch_name VARCHAR(128) NOT NULL,
    expected_head VARCHAR(255) NOT NULL,
    expected_version BIGINT UNSIGNED NOT NULL,
    node_id VARCHAR(255) NOT NULL,
    operation_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    status ENUM('STARTED','COMMITTED','FAILED','RECOVERY_REQUIRED') NOT NULL,
    failure_code VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    PRIMARY KEY (operation_id),
    KEY ix_dag_operation_recovery (model_id,status,created_at),
    KEY ix_dag_operation_branch (model_id,branch_name,created_at)
) ENGINE=InnoDB;

CREATE TABLE ithink_knowledge_dag_branch_events (
    branch_event_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    operation_id VARCHAR(128) NOT NULL,
    model_id VARCHAR(128) NOT NULL,
    branch_name VARCHAR(128) NOT NULL,
    from_node_id VARCHAR(255) NULL,
    to_node_id VARCHAR(255) NOT NULL,
    from_version BIGINT UNSIGNED NOT NULL,
    to_version BIGINT UNSIGNED NOT NULL,
    node_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (branch_event_id),
    UNIQUE KEY uq_dag_branch_event_operation (operation_id),
    KEY ix_dag_branch_event_history (model_id,branch_name,branch_event_id),
    CONSTRAINT fk_dag_branch_event_operation FOREIGN KEY (operation_id)
      REFERENCES ithink_knowledge_dag_operations(operation_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_dag_branch_event_from_node FOREIGN KEY (model_id,from_node_id)
      REFERENCES ithink_knowledge_history_nodes(model_id,node_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_dag_branch_event_to_node FOREIGN KEY (model_id,to_node_id)
      REFERENCES ithink_knowledge_history_nodes(model_id,node_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Keep node, parent-edge and entity-change tables append-only using deployment
-- privileges (no UPDATE/DELETE grants to the runtime role).
-- Branch movement is the only mutable pointer and must use expected head AND
-- pointer_version in one transaction. Branch event + pointer update are atomic.
-- STARTED operation rows are committed before node transaction; a process crash
-- leaves them visible for read-only inspection. No automatic recovery is defined.
