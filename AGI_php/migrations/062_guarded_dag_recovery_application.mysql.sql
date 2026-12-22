-- AL-186.66 — guarded recovery application receipt.
-- Extend the AL-186.65 decision event vocabulary so application is recorded
-- in the same transaction as the operation status transition.
ALTER TABLE ithink_knowledge_dag_recovery_decision_events
    MODIFY COLUMN event_type ENUM(
      'PROPOSED',
      'ATTESTED',
      'EVALUATED_READY',
      'EVALUATED_STALE',
      'EVALUATED_REJECTED',
      'EVALUATED_INSUFFICIENT',
      'APPLIED'
    ) NOT NULL;

-- Requires migrations 059, 060 and 061. Proposal only; never executed by PHP.
-- Runtime role needs SELECT/INSERT on this table and narrowly scoped UPDATE
-- on ithink_knowledge_dag_operations. Deny UPDATE/DELETE on application receipts.

CREATE TABLE ithink_knowledge_dag_recovery_applications (
    application_id VARCHAR(128) NOT NULL,
    decision_id VARCHAR(128) NOT NULL,
    operation_id VARCHAR(128) NOT NULL,
    model_id VARCHAR(128) NOT NULL,
    applied_by VARCHAR(255) NOT NULL,
    rationale TEXT NOT NULL,
    resolution ENUM('RECONCILE_AS_FAILED','RECONCILE_AS_COMMITTED') NOT NULL,
    classification VARCHAR(96) NOT NULL,
    evidence_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    from_status ENUM('STARTED') NOT NULL,
    to_status ENUM('FAILED','COMMITTED') NOT NULL,
    application_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (application_id),
    UNIQUE KEY uq_dag_recovery_application_decision (decision_id),
    UNIQUE KEY uq_dag_recovery_application_operation (operation_id),
    CONSTRAINT fk_dag_recovery_application_decision
      FOREIGN KEY (decision_id) REFERENCES ithink_knowledge_dag_recovery_decisions(decision_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_dag_recovery_application_operation
      FOREIGN KEY (operation_id) REFERENCES ithink_knowledge_dag_operations(operation_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- AL-186.66 does not modify DAG nodes, parent edges, entity changes, branch
-- pointers or branch events. The only permitted target mutation is the
-- operation journal status STARTED -> FAILED or STARTED -> COMMITTED.
-- Application receipt and operation status transition must commit atomically.
-- Enforce append-only INSERT/SELECT on this table and restrict operation
-- journal UPDATE privileges to the executor's narrow deployment role.
