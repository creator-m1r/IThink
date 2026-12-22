-- AL-186.65 — append-only DAG recovery decision ledger.
-- Requires migrations 059 and 060. Proposal only; never executed by PHP.
-- Deployment must grant INSERT/SELECT but deny UPDATE/DELETE on these tables.

CREATE TABLE ithink_knowledge_dag_recovery_decisions (
    decision_id VARCHAR(128) NOT NULL,
    operation_id VARCHAR(128) NOT NULL,
    model_id VARCHAR(128) NOT NULL,
    evidence_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    classification VARCHAR(96) NOT NULL,
    requested_resolution ENUM(
      'RECONCILE_AS_FAILED',
      'RECONCILE_AS_COMMITTED',
      'REVIEW_ONLY'
    ) NOT NULL,
    proposal_json LONGTEXT NOT NULL,
    created_by VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (decision_id),
    UNIQUE KEY uq_dag_recovery_decision_identity (operation_id,decision_id),
    KEY ix_dag_recovery_decision_operation (model_id,operation_id,created_at),
    CONSTRAINT fk_dag_recovery_decision_operation
      FOREIGN KEY (operation_id) REFERENCES ithink_knowledge_dag_operations(operation_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ithink_knowledge_dag_recovery_attestations (
    attestation_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    decision_id VARCHAR(128) NOT NULL,
    actor_id VARCHAR(255) NOT NULL,
    actor_role ENUM('INVESTIGATOR','INDEPENDENT_VERIFIER','APPROVER') NOT NULL,
    attested_evidence_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    attestation ENUM('SUPPORT','REJECT') NOT NULL,
    rationale TEXT NOT NULL,
    credential_reference VARCHAR(512) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (attestation_id),
    UNIQUE KEY uq_dag_recovery_actor_role (decision_id,actor_id,actor_role),
    KEY ix_dag_recovery_attestation_decision (decision_id,created_at),
    CONSTRAINT fk_dag_recovery_attestation_decision
      FOREIGN KEY (decision_id) REFERENCES ithink_knowledge_dag_recovery_decisions(decision_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ithink_knowledge_dag_recovery_decision_events (
    event_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    decision_id VARCHAR(128) NOT NULL,
    event_type ENUM(
      'PROPOSED',
      'ATTESTED',
      'EVALUATED_READY',
      'EVALUATED_STALE',
      'EVALUATED_REJECTED',
      'EVALUATED_INSUFFICIENT'
    ) NOT NULL,
    evidence_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    event_payload_json LONGTEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (event_id),
    KEY ix_dag_recovery_decision_event_history (decision_id,event_id),
    CONSTRAINT fk_dag_recovery_decision_event
      FOREIGN KEY (decision_id) REFERENCES ithink_knowledge_dag_recovery_decisions(decision_id)
      ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- This migration records proposals and attestations only. It does not grant
-- permission to alter the operation journal or branch pointers. A later
-- guarded executor must revalidate under row locks and commit an explicit,
-- separately audited state transition.
