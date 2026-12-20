PRAGMA foreign_keys = ON;

-- SQL registries define the vocabulary. PHP consumes these rows generically.
CREATE TABLE IF NOT EXISTS memory_operation_node_types (
    node_type_key TEXT PRIMARY KEY,
    display_label TEXT NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    is_entry INTEGER NOT NULL DEFAULT 0 CHECK (is_entry IN (0,1)),
    is_terminal INTEGER NOT NULL DEFAULT 0 CHECK (is_terminal IN (0,1)),
    required_control_outputs_json TEXT NOT NULL DEFAULT '[]',
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_operation_edge_types (
    edge_type_key TEXT PRIMARY KEY,
    display_label TEXT NOT NULL,
    edge_domain TEXT NOT NULL CHECK (edge_domain IN ('CONTROL','DATA','STATE','EXCEPTION')),
    control_label TEXT NULL,
    description TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_operation_variable_types (
    variable_type_key TEXT PRIMARY KEY,
    display_label TEXT NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_operation_graphs (
    graph_id TEXT PRIMARY KEY,
    candidate_id TEXT NOT NULL REFERENCES memory_structured_candidates(candidate_id),
    graph_revision INTEGER NOT NULL CHECK (graph_revision >= 1),
    parser_key TEXT NOT NULL,
    parser_version TEXT NOT NULL,
    source_content_sha256 TEXT NOT NULL,
    graph_content_sha256 TEXT NOT NULL,
    graph_status TEXT NOT NULL DEFAULT 'CANDIDATE' CHECK (graph_status = 'CANDIDATE'),
    structural_status TEXT NOT NULL CHECK (structural_status IN ('INCOMPLETE','STRUCTURALLY_VALID')),
    completeness_json TEXT NOT NULL,
    structural_report_json TEXT NOT NULL,
    semantic_validation TEXT NOT NULL DEFAULT 'NOT_PERFORMED',
    termination_analysis TEXT NOT NULL DEFAULT 'NOT_PERFORMED',
    evidence_validation TEXT NOT NULL DEFAULT 'NOT_PERFORMED',
    safety_review TEXT NOT NULL DEFAULT 'NOT_PERFORMED',
    execution_authorized INTEGER NOT NULL DEFAULT 0 CHECK (execution_authorized = 0),
    created_at TEXT NOT NULL,
    UNIQUE (candidate_id, parser_key, parser_version, graph_revision)
);

CREATE TABLE IF NOT EXISTS memory_operation_graph_nodes (
    node_id TEXT PRIMARY KEY,
    graph_id TEXT NOT NULL REFERENCES memory_operation_graphs(graph_id),
    node_key TEXT NOT NULL,
    node_type_key TEXT NOT NULL REFERENCES memory_operation_node_types(node_type_key),
    ordinal INTEGER NOT NULL CHECK (ordinal >= 0),
    label TEXT NOT NULL DEFAULT '',
    description TEXT NOT NULL DEFAULT '',
    payload_json TEXT NOT NULL DEFAULT '{}',
    source_extraction_id TEXT NOT NULL REFERENCES memory_document_extractions(extraction_id),
    source_start_byte INTEGER NOT NULL CHECK (source_start_byte >= 0),
    source_end_byte INTEGER NOT NULL CHECK (source_end_byte > source_start_byte),
    source_excerpt TEXT NOT NULL,
    source_excerpt_sha256 TEXT NOT NULL,
    created_at TEXT NOT NULL,
    UNIQUE (graph_id, node_key),
    UNIQUE (graph_id, node_id)
);

CREATE TABLE IF NOT EXISTS memory_operation_graph_edges (
    edge_id TEXT PRIMARY KEY,
    graph_id TEXT NOT NULL REFERENCES memory_operation_graphs(graph_id),
    edge_key TEXT NOT NULL,
    from_node_id TEXT NOT NULL,
    to_node_id TEXT NOT NULL,
    edge_type_key TEXT NOT NULL REFERENCES memory_operation_edge_types(edge_type_key),
    condition_json TEXT NOT NULL DEFAULT '{}',
    payload_json TEXT NOT NULL DEFAULT '{}',
    source_extraction_id TEXT NOT NULL REFERENCES memory_document_extractions(extraction_id),
    source_start_byte INTEGER NOT NULL CHECK (source_start_byte >= 0),
    source_end_byte INTEGER NOT NULL CHECK (source_end_byte > source_start_byte),
    source_excerpt TEXT NOT NULL,
    source_excerpt_sha256 TEXT NOT NULL,
    created_at TEXT NOT NULL,
    UNIQUE (graph_id, edge_key),
    FOREIGN KEY (graph_id, from_node_id)
        REFERENCES memory_operation_graph_nodes(graph_id, node_id),
    FOREIGN KEY (graph_id, to_node_id)
        REFERENCES memory_operation_graph_nodes(graph_id, node_id)
);

CREATE TABLE IF NOT EXISTS memory_operation_graph_variables (
    variable_id TEXT PRIMARY KEY,
    graph_id TEXT NOT NULL REFERENCES memory_operation_graphs(graph_id),
    variable_key TEXT NOT NULL,
    variable_type_key TEXT NOT NULL REFERENCES memory_operation_variable_types(variable_type_key),
    scope_key TEXT NOT NULL DEFAULT 'graph',
    mutability TEXT NOT NULL CHECK (mutability IN ('CONSTANT','MUTABLE','UNKNOWN')),
    initial_value_json TEXT NOT NULL DEFAULT 'null',
    description TEXT NOT NULL DEFAULT '',
    source_extraction_id TEXT NOT NULL REFERENCES memory_document_extractions(extraction_id),
    source_start_byte INTEGER NOT NULL CHECK (source_start_byte >= 0),
    source_end_byte INTEGER NOT NULL CHECK (source_end_byte > source_start_byte),
    source_excerpt TEXT NOT NULL,
    source_excerpt_sha256 TEXT NOT NULL,
    created_at TEXT NOT NULL,
    UNIQUE (graph_id, variable_key, scope_key)
);

CREATE INDEX IF NOT EXISTS idx_operation_graphs_candidate
    ON memory_operation_graphs(candidate_id, graph_revision);
CREATE INDEX IF NOT EXISTS idx_operation_nodes_graph_order
    ON memory_operation_graph_nodes(graph_id, ordinal, node_key);
CREATE INDEX IF NOT EXISTS idx_operation_edges_from
    ON memory_operation_graph_edges(graph_id, from_node_id, edge_type_key);
CREATE INDEX IF NOT EXISTS idx_operation_edges_to
    ON memory_operation_graph_edges(graph_id, to_node_id, edge_type_key);
CREATE INDEX IF NOT EXISTS idx_operation_variables_graph
    ON memory_operation_graph_variables(graph_id, scope_key, variable_key);

CREATE TRIGGER IF NOT EXISTS memory_operation_node_types_no_update BEFORE UPDATE ON memory_operation_node_types BEGIN SELECT RAISE(ABORT, 'memory_operation_node_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_node_types_no_delete BEFORE DELETE ON memory_operation_node_types BEGIN SELECT RAISE(ABORT, 'memory_operation_node_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_edge_types_no_update BEFORE UPDATE ON memory_operation_edge_types BEGIN SELECT RAISE(ABORT, 'memory_operation_edge_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_edge_types_no_delete BEFORE DELETE ON memory_operation_edge_types BEGIN SELECT RAISE(ABORT, 'memory_operation_edge_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_variable_types_no_update BEFORE UPDATE ON memory_operation_variable_types BEGIN SELECT RAISE(ABORT, 'memory_operation_variable_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_variable_types_no_delete BEFORE DELETE ON memory_operation_variable_types BEGIN SELECT RAISE(ABORT, 'memory_operation_variable_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_graphs_no_update BEFORE UPDATE ON memory_operation_graphs BEGIN SELECT RAISE(ABORT, 'memory_operation_graphs_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_graphs_no_delete BEFORE DELETE ON memory_operation_graphs BEGIN SELECT RAISE(ABORT, 'memory_operation_graphs_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_nodes_no_update BEFORE UPDATE ON memory_operation_graph_nodes BEGIN SELECT RAISE(ABORT, 'memory_operation_graph_nodes_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_nodes_no_delete BEFORE DELETE ON memory_operation_graph_nodes BEGIN SELECT RAISE(ABORT, 'memory_operation_graph_nodes_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_edges_no_update BEFORE UPDATE ON memory_operation_graph_edges BEGIN SELECT RAISE(ABORT, 'memory_operation_graph_edges_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_edges_no_delete BEFORE DELETE ON memory_operation_graph_edges BEGIN SELECT RAISE(ABORT, 'memory_operation_graph_edges_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_variables_no_update BEFORE UPDATE ON memory_operation_graph_variables BEGIN SELECT RAISE(ABORT, 'memory_operation_graph_variables_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_variables_no_delete BEFORE DELETE ON memory_operation_graph_variables BEGIN SELECT RAISE(ABORT, 'memory_operation_graph_variables_are_append_only'); END;

INSERT OR IGNORE INTO memory_operation_node_types
(node_type_key,display_label,description,is_entry,is_terminal,required_control_outputs_json,created_at) VALUES
('entry','Entry','Explicit graph entry point.',1,0,'[]','2026-12-19T00:00:00Z'),
('operation','Operation','Atomic action whose detailed meaning is supplied by the source-backed node payload.',0,0,'[]','2026-12-19T00:00:00Z'),
('condition','Condition','Decision point; outgoing control edges represent alternatives.',0,0,'["true","false"]','2026-12-19T00:00:00Z'),
('state_update','State update','Explicit mutation of a named state variable.',0,0,'[]','2026-12-19T00:00:00Z'),
('loop','Loop','Loop decision with explicit body and exit paths.',0,0,'["loop_body","loop_exit"]','2026-12-19T00:00:00Z'),
('return','Return','Explicit return/output operation.',0,1,'[]','2026-12-19T00:00:00Z'),
('error','Error','Explicit error or refusal outcome.',0,1,'[]','2026-12-19T00:00:00Z'),
('exit','Exit','Normal terminal point.',0,1,'[]','2026-12-19T00:00:00Z'),
('unknown','Unknown','Unresolved operation kind; retained without guessing.',0,0,'[]','2026-12-19T00:00:00Z');

INSERT OR IGNORE INTO memory_operation_edge_types
(edge_type_key,display_label,edge_domain,control_label,description,created_at) VALUES
('sequential','Sequential control flow','CONTROL','sequential','Next operation in sequence.','2026-12-19T00:00:00Z'),
('true','True branch','CONTROL','true','Condition is true.','2026-12-19T00:00:00Z'),
('false','False branch','CONTROL','false','Condition is false.','2026-12-19T00:00:00Z'),
('loop_body','Loop body','CONTROL','loop_body','Enter or repeat loop body.','2026-12-19T00:00:00Z'),
('loop_exit','Loop exit','CONTROL','loop_exit','Leave loop.','2026-12-19T00:00:00Z'),
('branch','Alternative branch','CONTROL','branch','Explicit named alternative; does not imply true/false.','2026-12-19T00:00:00Z'),
('exception','Exception transition','EXCEPTION','exception','Transition to a declared exceptional outcome.','2026-12-19T00:00:00Z'),
('data_dependency','Data dependency','DATA',NULL,'Data dependency; not a control-flow transition.','2026-12-19T00:00:00Z'),
('state_dependency','State dependency','STATE',NULL,'State dependency; not a control-flow transition.','2026-12-19T00:00:00Z');

INSERT OR IGNORE INTO memory_operation_variable_types
(variable_type_key,display_label,description,created_at) VALUES
('boolean','Boolean','True/false value.','2026-12-19T00:00:00Z'),
('integer','Integer','Discrete integer value.','2026-12-19T00:00:00Z'),
('decimal','Decimal','Finite or exact decimal value; representation policy must be declared by a future profile.','2026-12-19T00:00:00Z'),
('text','Text','Text value.','2026-12-19T00:00:00Z'),
('sequence','Sequence','Ordered collection.','2026-12-19T00:00:00Z'),
('record','Record','Named field collection.','2026-12-19T00:00:00Z'),
('reference','Reference','Reference to another declared object.','2026-12-19T00:00:00Z'),
('unknown','Unknown','Type has not been resolved; no coercion is permitted.','2026-12-19T00:00:00Z');
