-- AL-186.58 — crash-recovery metadata extension.
-- Requires AL-186.57 tables and MySQL 8.0+ / InnoDB.
-- Review and apply with the project's migration runner; never execute from PHP.

ALTER TABLE ithink_knowledge_snapshot_operations
    ADD COLUMN expected_parent_revision BIGINT UNSIGNED NULL
        AFTER revision,
    MODIFY COLUMN status ENUM(
        'STARTED',
        'COMMITTED',
        'FAILED',
        'RECOVERED_COMMITTED',
        'ABANDONED',
        'RECOVERY_REQUIRED'
    ) NOT NULL;

CREATE TABLE ithink_knowledge_recovery_events (
    recovery_event_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    operation_id VARCHAR(128) NOT NULL,
    model_id VARCHAR(128) NOT NULL,
    revision BIGINT UNSIGNED NOT NULL,
    from_status VARCHAR(32) NOT NULL,
    to_status VARCHAR(32) NOT NULL,
    assessment_json JSON NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (recovery_event_id),
    KEY ix_recovery_operation (operation_id, recovery_event_id),
    KEY ix_recovery_model (model_id, revision),
    CONSTRAINT fk_recovery_operation
      FOREIGN KEY (operation_id)
      REFERENCES ithink_knowledge_snapshot_operations(operation_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;
