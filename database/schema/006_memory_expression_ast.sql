PRAGMA foreign_keys = ON;

-- Expression vocabularies are versioned SQL data, not PHP domain constants.
CREATE TABLE IF NOT EXISTS memory_expression_node_types (
    node_type_key TEXT PRIMARY KEY,
    display_label TEXT NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_expression_value_types (
    value_type_key TEXT PRIMARY KEY,
    display_label TEXT NOT NULL,
    json_value_kinds_json TEXT NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_expression_operator_types (
    operator_key TEXT PRIMARY KEY,
    display_label TEXT NOT NULL,
    arity_min INTEGER NOT NULL CHECK (arity_min >= 0),
    arity_max INTEGER NOT NULL CHECK (arity_max >= arity_min),
    result_type_key TEXT NOT NULL REFERENCES memory_expression_value_types(value_type_key),
    operand_type_keys_json TEXT NOT NULL DEFAULT '[]',
    description TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_operation_expression_sets (
    expression_set_id TEXT PRIMARY KEY,
    graph_id TEXT NOT NULL REFERENCES memory_operation_graphs(graph_id),
    expression_revision INTEGER NOT NULL CHECK (expression_revision >= 1),
    parser_key TEXT NOT NULL,
    parser_version TEXT NOT NULL,
    content_sha256 TEXT NOT NULL,
    structural_status TEXT NOT NULL CHECK (structural_status IN ('INCOMPLETE','STRUCTURALLY_VALID')),
    type_status TEXT NOT NULL CHECK (type_status IN ('TYPE_CHECKED','TYPE_UNRESOLVED','TYPE_INVALID','NOT_PERFORMED')),
    validation_report_json TEXT NOT NULL,
    execution_authorized INTEGER NOT NULL DEFAULT 0 CHECK (execution_authorized = 0),
    created_at TEXT NOT NULL,
    UNIQUE (graph_id, parser_key, parser_version, expression_revision)
);

CREATE TABLE IF NOT EXISTS memory_operation_expressions (
    expression_id TEXT PRIMARY KEY,
    expression_set_id TEXT NOT NULL REFERENCES memory_operation_expression_sets(expression_set_id),
    expression_key TEXT NOT NULL,
    purpose TEXT NOT NULL,
    target_kind TEXT NOT NULL CHECK (target_kind IN ('node','edge','variable','unbound')),
    target_key TEXT NOT NULL DEFAULT '',
    target_scope_key TEXT NOT NULL DEFAULT 'graph',
    slot_key TEXT NOT NULL DEFAULT 'value',
    root_node_id TEXT NOT NULL,
    created_at TEXT NOT NULL,
    FOREIGN KEY (expression_set_id, expression_key, root_node_id)
        REFERENCES memory_operation_expression_nodes(expression_set_id, expression_key, expression_node_id),
    UNIQUE (expression_set_id, expression_key)
);

CREATE TABLE IF NOT EXISTS memory_operation_expression_nodes (
    expression_node_id TEXT PRIMARY KEY,
    expression_set_id TEXT NOT NULL REFERENCES memory_operation_expression_sets(expression_set_id),
    expression_key TEXT NOT NULL,
    node_key TEXT NOT NULL,
    node_type_key TEXT NOT NULL REFERENCES memory_expression_node_types(node_type_key),
    operator_key TEXT NULL REFERENCES memory_expression_operator_types(operator_key),
    literal_type_key TEXT NULL REFERENCES memory_expression_value_types(value_type_key),
    literal_value_json TEXT NOT NULL DEFAULT 'null',
    variable_key TEXT NULL,
    variable_scope_key TEXT NULL,
    ordinal INTEGER NOT NULL CHECK (ordinal >= 0),
    source_extraction_id TEXT NOT NULL REFERENCES memory_document_extractions(extraction_id),
    source_start_byte INTEGER NOT NULL CHECK (source_start_byte >= 0),
    source_end_byte INTEGER NOT NULL CHECK (source_end_byte > source_start_byte),
    source_excerpt TEXT NOT NULL,
    source_excerpt_sha256 TEXT NOT NULL,
    created_at TEXT NOT NULL,
    UNIQUE (expression_set_id, expression_key, node_key),
    UNIQUE (expression_set_id, expression_node_id),
    UNIQUE (expression_set_id, expression_key, expression_node_id)
);

CREATE TABLE IF NOT EXISTS memory_operation_expression_edges (
    expression_edge_id TEXT PRIMARY KEY,
    expression_set_id TEXT NOT NULL REFERENCES memory_operation_expression_sets(expression_set_id),
    expression_key TEXT NOT NULL,
    parent_node_id TEXT NOT NULL,
    child_node_id TEXT NOT NULL,
    child_ordinal INTEGER NOT NULL CHECK (child_ordinal >= 0),
    argument_role TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL,
    UNIQUE (expression_set_id, expression_key, parent_node_id, child_ordinal),
    UNIQUE (expression_set_id, expression_key, child_node_id),
    FOREIGN KEY (expression_set_id, expression_key, parent_node_id)
        REFERENCES memory_operation_expression_nodes(expression_set_id, expression_key, expression_node_id),
    FOREIGN KEY (expression_set_id, expression_key, child_node_id)
        REFERENCES memory_operation_expression_nodes(expression_set_id, expression_key, expression_node_id)
);

CREATE INDEX IF NOT EXISTS idx_expression_sets_graph
    ON memory_operation_expression_sets(graph_id, expression_revision);
CREATE INDEX IF NOT EXISTS idx_expression_nodes_set
    ON memory_operation_expression_nodes(expression_set_id, expression_key, ordinal);
CREATE INDEX IF NOT EXISTS idx_expression_edges_parent
    ON memory_operation_expression_edges(expression_set_id, expression_key, parent_node_id, child_ordinal);

CREATE TRIGGER IF NOT EXISTS memory_expression_node_types_no_update BEFORE UPDATE ON memory_expression_node_types BEGIN SELECT RAISE(ABORT, 'memory_expression_node_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_expression_node_types_no_delete BEFORE DELETE ON memory_expression_node_types BEGIN SELECT RAISE(ABORT, 'memory_expression_node_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_expression_value_types_no_update BEFORE UPDATE ON memory_expression_value_types BEGIN SELECT RAISE(ABORT, 'memory_expression_value_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_expression_value_types_no_delete BEFORE DELETE ON memory_expression_value_types BEGIN SELECT RAISE(ABORT, 'memory_expression_value_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_expression_operator_types_no_update BEFORE UPDATE ON memory_expression_operator_types BEGIN SELECT RAISE(ABORT, 'memory_expression_operator_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_expression_operator_types_no_delete BEFORE DELETE ON memory_expression_operator_types BEGIN SELECT RAISE(ABORT, 'memory_expression_operator_types_are_versioned_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_expression_sets_no_update BEFORE UPDATE ON memory_operation_expression_sets BEGIN SELECT RAISE(ABORT, 'memory_operation_expression_sets_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_expression_sets_no_delete BEFORE DELETE ON memory_operation_expression_sets BEGIN SELECT RAISE(ABORT, 'memory_operation_expression_sets_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_expressions_no_update BEFORE UPDATE ON memory_operation_expressions BEGIN SELECT RAISE(ABORT, 'memory_operation_expressions_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_expressions_no_delete BEFORE DELETE ON memory_operation_expressions BEGIN SELECT RAISE(ABORT, 'memory_operation_expressions_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_expression_nodes_no_update BEFORE UPDATE ON memory_operation_expression_nodes BEGIN SELECT RAISE(ABORT, 'memory_operation_expression_nodes_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_expression_nodes_no_delete BEFORE DELETE ON memory_operation_expression_nodes BEGIN SELECT RAISE(ABORT, 'memory_operation_expression_nodes_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_expression_edges_no_update BEFORE UPDATE ON memory_operation_expression_edges BEGIN SELECT RAISE(ABORT, 'memory_operation_expression_edges_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_operation_expression_edges_no_delete BEFORE DELETE ON memory_operation_expression_edges BEGIN SELECT RAISE(ABORT, 'memory_operation_expression_edges_are_append_only'); END;

INSERT OR IGNORE INTO memory_expression_node_types (node_type_key,display_label,description,created_at) VALUES
('literal','Literal','Explicit source-grounded literal value.','2026-12-19T00:00:00Z'),
('variable_reference','Variable reference','Reference to a declared graph variable.','2026-12-19T00:00:00Z'),
('operator','Operator','Operator whose arity and type contract are stored in SQL.','2026-12-19T00:00:00Z'),
('unknown','Unknown','Unresolved expression fragment; never evaluated or guessed.','2026-12-19T00:00:00Z');

INSERT OR IGNORE INTO memory_expression_value_types (value_type_key,display_label,json_value_kinds_json,description,created_at) VALUES
('boolean','Boolean','["boolean"]','True or false.','2026-12-19T00:00:00Z'),
('integer','Integer','["integer"]','Discrete integer.','2026-12-19T00:00:00Z'),
('decimal','Decimal','["integer","double"]','JSON numeric value; exact decimal policy remains profile-defined.','2026-12-19T00:00:00Z'),
('text','Text','["string"]','Unicode text.','2026-12-19T00:00:00Z'),
('unknown','Unknown','[]','Type unresolved; no implicit coercion.','2026-12-19T00:00:00Z');

INSERT OR IGNORE INTO memory_expression_operator_types
(operator_key,display_label,arity_min,arity_max,result_type_key,operand_type_keys_json,description,created_at) VALUES
('logical_not','Logical NOT',1,1,'boolean','["boolean"]','Negates a boolean operand.','2026-12-19T00:00:00Z'),
('logical_and','Logical AND',2,2,'boolean','["boolean"]','Conjunction of two boolean operands.','2026-12-19T00:00:00Z'),
('logical_or','Logical OR',2,2,'boolean','["boolean"]','Disjunction of two boolean operands.','2026-12-19T00:00:00Z'),
('equal_integer','Integer equality',2,2,'boolean','["integer"]','Equality comparison for integer operands.','2026-12-19T00:00:00Z'),
('less_integer','Integer less-than',2,2,'boolean','["integer"]','Less-than comparison for integer operands.','2026-12-19T00:00:00Z'),
('add_integer','Integer addition',2,2,'integer','["integer"]','Addition for integer operands.','2026-12-19T00:00:00Z'),
('subtract_integer','Integer subtraction',2,2,'integer','["integer"]','Subtraction for integer operands.','2026-12-19T00:00:00Z');
