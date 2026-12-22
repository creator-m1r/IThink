-- AL-186.58 — crash-recovery metadata extension.
-- Requires AL-186.57 tables and MySQL 8.0+ / InnoDB.
-- Review and apply with the project's migration runner; never execute from PHP.

ALTER TABLE ithink_knowledge_snapshot_operations
    ADD COLUMN expected_parent_revision BIGINT UNSIGNED NULL AFTER revision,
    ADD COLUMN expected_parent_known TINYINT(1) NOT NULL DEFAULT 0 AFTER expected_parent_revision,
    MODIFY COLUMN status ENUM(
        'STARTED',
        'COMMITTED',
        'FAILED',
        'RECOVERED_COMMITTED',
        'ABANDONED',
        'RECOVERY_REQUIRED'
    ) NOT NULL;

-- Preserve exact JSON bytes for subsequent SHA-256 checks. MySQL JSON columns
-- normalize their textual representation; LONGTEXT preserves the canonical
-- JSON string emitted by the PHP repository.
ALTER TABLE ithink_knowledge_snapshots
    MODIFY snapshot_json LONGTEXT NOT NULL,
    MODIFY model_json LONGTEXT NOT NULL,
    MODIFY dependency_index_json LONGTEXT NOT NULL;

ALTER TABLE ithink_knowledge_snapshot_events
    MODIFY event_json LONGTEXT NOT NULL;

-- Re-fingerprint the stored representation for historical snapshot rows.
-- Legacy operation rows retain expected_parent_known = 0 and are not eligible
-- for automatic reconciliation because their original parent cannot be inferred.
UPDATE ithink_knowledge_snapshots
SET snapshot_fingerprint = SHA2(snapshot_json, 256);

CREATE TABLE ithink_knowledge_recovery_events (
    recovery_event_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    operation_id VARCHAR(128) NOT NULL,
    model_id VARCHAR(128) NOT NULL,
    revision BIGINT UNSIGNED NOT NULL,
    from_status VARCHAR(32) NOT NULL,
    to_status VARCHAR(32) NOT NULL,
    assessment_json LONGTEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (recovery_event_id),
    KEY ix_recovery_operation (operation_id, recovery_event_id),
    KEY ix_recovery_model (model_id, revision),
    CONSTRAINT fk_recovery_operation
      FOREIGN KEY (operation_id)
      REFERENCES ithink_knowledge_snapshot_operations(operation_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;
