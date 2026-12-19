PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS memory_documents (
 document_id TEXT PRIMARY KEY,
 source_path TEXT NOT NULL UNIQUE,
 document_type TEXT NOT NULL,
 title TEXT NOT NULL,
 current_version INTEGER NOT NULL,
 created_at TEXT NOT NULL,
 updated_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memory_document_versions (
 document_id TEXT NOT NULL REFERENCES memory_documents(document_id),
 version_no INTEGER NOT NULL,
 source_id TEXT NOT NULL REFERENCES memory_sources(source_id),
 repository_ref TEXT NOT NULL,
 repository_blob_sha TEXT NULL,
 content_sha256 TEXT NOT NULL,
 content_text TEXT NOT NULL,
 byte_count INTEGER NOT NULL,
 line_count INTEGER NOT NULL,
 identity_json TEXT NOT NULL DEFAULT '{}',
 metadata_json TEXT NOT NULL DEFAULT '{}',
 imported_at TEXT NOT NULL,
 importer_version TEXT NOT NULL,
 PRIMARY KEY(document_id, version_no)
);

CREATE TABLE IF NOT EXISTS memory_document_ingestion_runs (
 run_id TEXT PRIMARY KEY,
 started_at TEXT NOT NULL,
 completed_at TEXT NOT NULL,
 status TEXT NOT NULL,
 manifest_hash TEXT NOT NULL,
 scanned_count INTEGER NOT NULL,
 imported_count INTEGER NOT NULL,
 unchanged_count INTEGER NOT NULL,
 failed_count INTEGER NOT NULL,
 roots_json TEXT NOT NULL,
 report_json TEXT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_memory_documents_type ON memory_documents(document_type, source_path);
CREATE INDEX IF NOT EXISTS idx_memory_document_versions_hash ON memory_document_versions(content_sha256);
CREATE INDEX IF NOT EXISTS idx_memory_document_versions_source ON memory_document_versions(source_id);
CREATE INDEX IF NOT EXISTS idx_memory_document_runs_time ON memory_document_ingestion_runs(completed_at);

CREATE TRIGGER IF NOT EXISTS memory_document_versions_no_update BEFORE UPDATE ON memory_document_versions BEGIN SELECT RAISE(ABORT, 'memory_document_versions_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_document_versions_no_delete BEFORE DELETE ON memory_document_versions BEGIN SELECT RAISE(ABORT, 'memory_document_versions_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_documents_no_delete BEFORE DELETE ON memory_documents BEGIN SELECT RAISE(ABORT, 'memory_documents_cannot_be_deleted'); END;
CREATE TRIGGER IF NOT EXISTS memory_document_runs_no_update BEFORE UPDATE ON memory_document_ingestion_runs BEGIN SELECT RAISE(ABORT, 'memory_document_ingestion_runs_are_append_only'); END;
CREATE TRIGGER IF NOT EXISTS memory_document_runs_no_delete BEFORE DELETE ON memory_document_ingestion_runs BEGIN SELECT RAISE(ABORT, 'memory_document_ingestion_runs_are_append_only'); END;
