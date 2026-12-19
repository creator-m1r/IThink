PRAGMA foreign_keys = ON;

-- Extracted spans are immutable interpretations of immutable document versions.
-- They are candidates for review, never verified knowledge by themselves.
CREATE TABLE IF NOT EXISTS memory_document_extractions (
    extraction_id TEXT PRIMARY KEY,
    document_id TEXT NOT NULL,
    document_version INTEGER NOT NULL,
    extraction_key TEXT NOT NULL,
    extraction_kind TEXT NOT NULL,
    extractor_key TEXT NOT NULL,
    extractor_version TEXT NOT NULL,
    source_content_sha256 TEXT NOT NULL,
    start_byte INTEGER NOT NULL CHECK (start_byte >= 0),
    end_byte INTEGER NOT NULL CHECK (end_byte >= start_byte),
    start_line INTEGER NOT NULL CHECK (start_line >= 1),
    end_line INTEGER NOT NULL CHECK (end_line >= start_line),
    heading_path_json TEXT NOT NULL DEFAULT '[]',
    extracted_text TEXT NOT NULL,
    extracted_text_sha256 TEXT NOT NULL,
    payload_json TEXT NOT NULL DEFAULT '{}',
    extraction_status TEXT NOT NULL DEFAULT 'CANDIDATE',
    created_at TEXT NOT NULL,
    FOREIGN KEY (document_id, document_version)
        REFERENCES memory_document_versions(document_id, version_no),
    UNIQUE (document_id, document_version, extractor_key, extractor_version, extraction_key)
);

CREATE TABLE IF NOT EXISTS memory_document_extraction_reviews (
    review_id TEXT PRIMARY KEY,
    extraction_id TEXT NOT NULL REFERENCES memory_document_extractions(extraction_id),
    decision TEXT NOT NULL CHECK (decision IN ('ACCEPTED_FOR_STRUCTURING', 'REJECTED', 'NEEDS_REVISION', 'DEFERRED')),
    reviewer_id TEXT NOT NULL,
    reason TEXT NOT NULL,
    evidence_json TEXT NOT NULL DEFAULT '[]',
    reviewed_at TEXT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_document_extractions_document
    ON memory_document_extractions(document_id, document_version, start_byte);
CREATE INDEX IF NOT EXISTS idx_document_extractions_kind_status
    ON memory_document_extractions(extraction_kind, extraction_status);
CREATE INDEX IF NOT EXISTS idx_document_extraction_reviews_extraction
    ON memory_document_extraction_reviews(extraction_id, reviewed_at);

CREATE TRIGGER IF NOT EXISTS memory_document_extractions_no_update
BEFORE UPDATE ON memory_document_extractions BEGIN
    SELECT RAISE(ABORT, 'memory_document_extractions_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_document_extractions_no_delete
BEFORE DELETE ON memory_document_extractions BEGIN
    SELECT RAISE(ABORT, 'memory_document_extractions_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_document_extraction_reviews_no_update
BEFORE UPDATE ON memory_document_extraction_reviews BEGIN
    SELECT RAISE(ABORT, 'memory_document_extraction_reviews_are_append_only');
END;
CREATE TRIGGER IF NOT EXISTS memory_document_extraction_reviews_no_delete
BEFORE DELETE ON memory_document_extraction_reviews BEGIN
    SELECT RAISE(ABORT, 'memory_document_extraction_reviews_are_append_only');
END;
