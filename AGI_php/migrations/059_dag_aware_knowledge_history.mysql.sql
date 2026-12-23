-- AL-186.62 — DAG-aware knowledge history (MySQL 8.0+ / InnoDB).
-- Proposal only. Review naming, collation, retention and deployment privileges.
-- No migration is executed by application code.

CREATE TABLE ithink_knowledge_history_nodes (
    model_id VARCHAR(128) NOT NULL,
    node_id VARCHAR(255) NOT NULL,
    node_kind ENUM('ROOT','CHANGE','MERGE') NOT NULL,
    payload_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    node_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    payload_location VARCHAR(1024) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (model_id,node_id),
    KEY ix_history_node_kind (model_id,node_kind,created_at)
) ENGINE=InnoDB;

CREATE TABLE ithink_knowledge_history_parent_edges (
    model_id VARCHAR(128) NOT NULL,
    child_node_id VARCHAR(255) NOT NULL,
    parent_node_id VARCHAR(255) NOT NULL,
    parent_ordinal SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (model_id,child_node_id,parent_node_id),
    UNIQUE KEY uq_history_parent_ordinal (model_id,child_node_id,parent_ordinal),
    KEY ix_history_parent_reverse (model_id,parent_node_id),
    CONSTRAINT fk_history_child_node FOREIGN KEY (model_id,child_node_id)
      REFERENCES ithink_knowledge_history_nodes(model_id,node_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_history_parent_node FOREIGN KEY (model_id,parent_node_id)
      REFERENCES ithink_knowledge_history_nodes(model_id,node_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT ck_history_no_self_parent CHECK (child_node_id <> parent_node_id)
) ENGINE=InnoDB;

CREATE TABLE ithink_knowledge_history_changes (
    model_id VARCHAR(128) NOT NULL,
    node_id VARCHAR(255) NOT NULL,
    entity_id VARCHAR(255) NOT NULL,
    operation ENUM('ASSERT','UPDATE','RETRACT') NOT NULL,
    base_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    value_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    resolution_kind ENUM('NONE','EXPLICIT') NOT NULL DEFAULT 'NONE',
    PRIMARY KEY (model_id,node_id,entity_id),
    CONSTRAINT fk_history_change_node FOREIGN KEY (model_id,node_id)
      REFERENCES ithink_knowledge_history_nodes(model_id,node_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ithink_knowledge_history_branches (
    model_id VARCHAR(128) NOT NULL,
    branch_name VARCHAR(128) NOT NULL,
    head_node_id VARCHAR(255) NOT NULL,
    pointer_version BIGINT UNSIGNED NOT NULL DEFAULT 1,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (model_id,branch_name),
    KEY ix_history_branch_head (model_id,head_node_id),
    CONSTRAINT fk_history_branch_head FOREIGN KEY (model_id,head_node_id)
      REFERENCES ithink_knowledge_history_nodes(model_id,node_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Deployment must restrict UPDATE/DELETE on node, parent-edge and change tables.
-- Branch pointer updates must compare pointer_version and expected head in one transaction.
-- SQL foreign keys cannot by themselves prevent multi-node cycles; the application
-- must validate acyclicity before committing a new node and edge set.
