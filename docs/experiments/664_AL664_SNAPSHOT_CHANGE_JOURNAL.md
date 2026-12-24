# EXP-664 — Snapshot Change Journal

**Status:** source, lifecycle auditor, deterministic fixtures and documentation published; PHP runtime/lint not executed.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

AL-664 supplies an in-memory append-only event builder and auditor. Events are globally ordered and hash-linked; each domain has an independently checked lifecycle. A fully recorded failure followed by release can be a valid journal, while a truncated lifecycle is incomplete.

Sixteen assertions are authored. Hash integrity is deliberately not represented as writer authenticity, source truth, durable storage, or proof against truncation without an externally anchored terminal digest. No GitHub Actions workflow was run.
