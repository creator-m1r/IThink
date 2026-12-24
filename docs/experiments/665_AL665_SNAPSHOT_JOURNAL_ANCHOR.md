# EXP-665 — Snapshot Journal Anchor

**Status:** implementation, test fixture, runner registration and documentation published; PHP lint/runtime not executed.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

The AL-665 anchor envelope binds the complete AL-664 journal's count and terminal checkpoint. Verification compares the independently audited retained journal with the envelope and reports prefix deletion, truncation, event mutation, and envelope alteration.

The test file contains 17 assertions. No GitHub Actions workflow was run. A checkpoint is only useful against truncation if stored outside the mutable journal domain; AL-665 deliberately does not claim external persistence, authority authentication, trusted time, or source truth.
