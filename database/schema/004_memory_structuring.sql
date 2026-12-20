PRAGMA foreign_keys = ON;

-- Data-driven structure definitions. New field concepts and heading aliases are SQL data,
-- not PHP switch/case branches. Registry versions are immutable.
CREATE TABLE IF NOT EXISTS memory_structuring_profiles (
    profile_key TEXT NOT NULL,
    profile_version TEXT NOT NULL,
    title TEXT NOT NULL,
    target_record_type TEXT NOT NULL,
    description TEXT NOT NULL,
    created_at TEXT NOT NULL,
    PRIMARY KEY (profile_key, profile_version)
);

CREATE TABLE IF NOT EXISTS memory_structuring_field_definitions (
    profile_key TEXT NOT NULL,
    profile_version TEXT NOT NULL,
    field_key TEXT NOT NULL,
    display_label TEXT NOT NULL,
    value_kind TEXT NOT NULL,
    required_for_completeness INTEGER NOT NULL DEFAULT 0 CHECK (required_for_completeness IN (0,1)),
    display_order INTEGER NOT NULL DEFAULT 0,
    description TEXT NOT NULL DEFAULT '',
    PRIMARY KEY (profile_key, profile_version, field_key),
    FOREIGN KEY (profile_key, profile_version)
        REFERENCES memory_structuring_profiles(profile_key, profile_version)
);

CREATE TABLE IF NOT EXISTS memory_structuring_heading_aliases (
    profile_key TEXT NOT NULL,
    profile_version TEXT NOT NULL,
    normalized_heading TEXT NOT NULL,
    field_key TEXT NOT NULL,
    created_at TEXT NOT NULL,
    PRIMARY KEY (profile_key, profile_version, normalized_heading),
    FOREIGN KEY (profile_key, profile_version, field_key)
        REFERENCES memory_structuring_field_definitions(profile_key, profile_version, field_key)
);

-- A structured candidate is a reviewed interpretation of source spans, not an active algorithm.
CREATE TABLE IF NOT EXISTS memory_structured_candidates (
    candidate_id TEXT PRIMARY KEY,
    document_id TEXT NOT NULL,
    document_version INTEGER NOT NULL,
    candidate_revision INTEGER NOT NULL CHECK (candidate_revision >= 1),
    profile_key TEXT NOT NULL,
    profile_version TEXT NOT NULL,
    parser_key TEXT NOT NULL,
    parser_version TEXT NOT NULL,
    source_content_sha256 TEXT NOT NULL,
    candidate_status TEXT NOT NULL DEFAULT 'CANDIDATE',
    completeness_json TEXT NOT NULL DEFAULT '{}',
    created_at TEXT NOT NULL,
    UNIQUE (document_id, document_version, profile_key, profile_version, candidate_revision),
    FOREIGN KEY (document_id, document_version)
        REFERENCES memory_document_versions(document_id, version_no),
    FOREIGN KEY (profile_key, profile_version)
        REFERENCES memory_structuring_profiles(profile_key, profile_version)
);

CREATE TABLE IF NOT EXISTS memory_structured_candidate_fields (
    candidate_field_id TEXT PRIMARY KEY,
    candidate_id TEXT NOT NULL REFERENCES memory_structured_candidates(candidate_id),
    field_key TEXT NOT NULL,
    occurrence_index INTEGER NOT NULL CHECK (occurrence_index >= 1),
    extraction_id TEXT NOT NULL REFERENCES memory_document_extractions(extraction_id),
    heading_path_json TEXT NOT NULL,
    value_kind TEXT NOT NULL,
    value_text TEXT NOT NULL,
    value_sha256 TEXT NOT NULL,
    created_at TEXT NOT NULL,
    UNIQUE (candidate_id, field_key, occurrence_index)
);

CREATE INDEX IF NOT EXISTS idx_structured_candidates_document
    ON memory_structured_candidates(document_id, document_version);
CREATE INDEX IF NOT EXISTS idx_structured_candidates_status
    ON memory_structured_candidates(candidate_status, profile_key);
CREATE INDEX IF NOT EXISTS idx_structured_candidate_fields_candidate
    ON memory_structured_candidate_fields(candidate_id, field_key, occurrence_index);

CREATE TRIGGER IF NOT EXISTS memory_structuring_profiles_no_update
BEFORE UPDATE ON memory_structuring_profiles BEGIN
    SELECT RAISE(ABORT, 'memory_structuring_profiles_are_versioned_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_structuring_profiles_no_delete
BEFORE DELETE ON memory_structuring_profiles BEGIN
    SELECT RAISE(ABORT, 'memory_structuring_profiles_are_versioned_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_structuring_field_definitions_no_update
BEFORE UPDATE ON memory_structuring_field_definitions BEGIN
    SELECT RAISE(ABORT, 'memory_structuring_field_definitions_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_structuring_field_definitions_no_delete
BEFORE DELETE ON memory_structuring_field_definitions BEGIN
    SELECT RAISE(ABORT, 'memory_structuring_field_definitions_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_structuring_heading_aliases_no_update
BEFORE UPDATE ON memory_structuring_heading_aliases BEGIN
    SELECT RAISE(ABORT, 'memory_structuring_heading_aliases_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_structuring_heading_aliases_no_delete
BEFORE DELETE ON memory_structuring_heading_aliases BEGIN
    SELECT RAISE(ABORT, 'memory_structuring_heading_aliases_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_structured_candidates_no_update
BEFORE UPDATE ON memory_structured_candidates BEGIN
    SELECT RAISE(ABORT, 'memory_structured_candidates_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_structured_candidates_no_delete
BEFORE DELETE ON memory_structured_candidates BEGIN
    SELECT RAISE(ABORT, 'memory_structured_candidates_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_structured_candidate_fields_no_update
BEFORE UPDATE ON memory_structured_candidate_fields BEGIN
    SELECT RAISE(ABORT, 'memory_structured_candidate_fields_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_structured_candidate_fields_no_delete
BEFORE DELETE ON memory_structured_candidate_fields BEGIN
    SELECT RAISE(ABORT, 'memory_structured_candidate_fields_are_append_only');
END;

INSERT OR IGNORE INTO memory_structuring_profiles
(profile_key, profile_version, title, target_record_type, description, created_at)
VALUES
('algorithm_passport', '1.0.0', 'Algorithm passport', 'algorithm',
 'Data-driven structure for algorithm descriptions. This profile defines fields and heading aliases only; it does not assert correctness.', '2026-12-19T00:00:00Z');

INSERT OR IGNORE INTO memory_structuring_field_definitions
(profile_key,profile_version,field_key,display_label,value_kind,required_for_completeness,display_order,description)
VALUES
('algorithm_passport','1.0.0','purpose','Purpose','text',1,10,'Intended purpose and problem being addressed'),
('algorithm_passport','1.0.0','scope','Scope','text',0,20,'Applicability boundaries and operating context'),
('algorithm_passport','1.0.0','inputs','Inputs','text',1,30,'Required input data and its format'),
('algorithm_passport','1.0.0','preconditions','Preconditions','text',0,40,'Conditions that must hold before execution'),
('algorithm_passport','1.0.0','steps','Operations and steps','sequence',1,50,'Ordered operations and procedural steps'),
('algorithm_passport','1.0.0','branches','Branches and decisions','sequence',0,60,'Conditional branches and decision criteria'),
('algorithm_passport','1.0.0','states','States and variables','text',0,70,'Intermediate states, variables and state transitions'),
('algorithm_passport','1.0.0','outputs','Outputs','text',1,80,'Expected outputs and their representation'),
('algorithm_passport','1.0.0','termination','Termination conditions','text',0,90,'Completion, stopping and convergence conditions'),
('algorithm_passport','1.0.0','errors','Errors and recovery','text',0,100,'Failure modes, exceptions and recovery'),
('algorithm_passport','1.0.0','constraints','Constraints','text',0,110,'Resource, technical, legal and safety constraints'),
('algorithm_passport','1.0.0','assumptions','Assumptions','text',0,120,'Assumptions and conditions not yet verified'),
('algorithm_passport','1.0.0','validation','Validation and tests','text',0,130,'Test methods, acceptance criteria and reproducibility'),
('algorithm_passport','1.0.0','evidence','Evidence and sources','text',0,140,'Supporting evidence and source references'),
('algorithm_passport','1.0.0','counterexamples','Counterexamples and limitations','text',0,150,'Known counterexamples, failures and limitations'),
('algorithm_passport','1.0.0','dependencies','Dependencies and relations','text',0,160,'Related algorithms, concepts, skills and external dependencies');

INSERT OR IGNORE INTO memory_structuring_heading_aliases
(profile_key,profile_version,normalized_heading,field_key,created_at)
VALUES
('algorithm_passport','1.0.0','purpose','purpose','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','назначение','purpose','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','цель','purpose','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','задача','purpose','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','scope','scope','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','область применения','scope','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','применимость','scope','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','inputs','inputs','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','входные данные','inputs','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','вход','inputs','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','preconditions','preconditions','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','предварительные условия','preconditions','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','предусловия','preconditions','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','steps','steps','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','steps of algorithm','steps','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','шаги алгоритма','steps','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','порядок выполнения','steps','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','алгоритм работы','steps','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','этапы','steps','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','branches','branches','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','ветвления','branches','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','условия перехода','branches','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','принятие решения','branches','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','states','states','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','состояния','states','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','переменные','states','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','выходные данные','outputs','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','выход','outputs','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','outputs','outputs','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','termination','termination','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','условия завершения','termination','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','критерии остановки','termination','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','errors','errors','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','ошибки','errors','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','обработка ошибок','errors','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','восстановление','errors','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','constraints','constraints','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','ограничения','constraints','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','assumptions','assumptions','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','допущения','assumptions','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','предположения','assumptions','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','validation','validation','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','проверка','validation','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','проверки','validation','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','тестирование','validation','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','критерии приемки','validation','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','evidence','evidence','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','доказательства','evidence','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','источники','evidence','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','counterexamples','counterexamples','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','контрпримеры','counterexamples','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','ограничения метода','counterexamples','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','dependencies','dependencies','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','зависимости','dependencies','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','связи','dependencies','2026-12-19T00:00:00Z'),
('algorithm_passport','1.0.0','связанные алгоритмы','dependencies','2026-12-19T00:00:00Z');
