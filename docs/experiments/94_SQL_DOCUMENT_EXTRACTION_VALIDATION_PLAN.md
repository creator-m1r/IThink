# EXP-94 — SQL document extraction and source-span provenance

**Status:** NOT_STARTED. No local PHP lint or execution is claimed.  
**Execution policy:** local/manual only; GitHub Actions (CL) prohibited without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-94-01 | Install migration 003 on fresh database | Extraction and review tables exist | NOT_STARTED |
| EXP-94-02 | Install migration 003 twice | Idempotent; no data loss | NOT_STARTED |
| EXP-94-03 | Existing database with migrations 001/002 | Migration 003 installs without rewriting prior rows | NOT_STARTED |
| EXP-94-04 | Missing migration 003 | Initialization fails explicitly | NOT_STARTED |
| EXP-94-05 | Extract Markdown headings | One candidate per heading, in source order | NOT_STARTED |
| EXP-94-06 | Nested headings | Heading path preserves hierarchy | NOT_STARTED |
| EXP-94-07 | Parent section with child headings | Parent span ends at next equal/higher-level heading and includes nested content | NOT_STARTED |
| EXP-94-08 | UTF-8 Cyrillic text before a heading | Byte offsets identify exact source bytes | NOT_STARTED |
| EXP-94-09 | CRLF source | Exact byte offsets and line positions remain correct | NOT_STARTED |
| EXP-94-10 | Heading with closing hashes | Heading title parsed without altering source span | NOT_STARTED |
| EXP-94-11 | No Markdown headings | Empty extraction list; source document remains stored | NOT_STARTED |
| EXP-94-12 | Wrong source SHA-256 | Extraction rejected before segmentation | NOT_STARTED |
| EXP-94-13 | Persist exact source span | Full extracted substring stored unchanged | NOT_STARTED |
| EXP-94-14 | Wrong source version | Foreign key / repository validation rejects extraction | NOT_STARTED |
| EXP-94-15 | Wrong source content hash | Repository rejects extraction | NOT_STARTED |
| EXP-94-16 | Out-of-range byte offsets | Repository rejects extraction | NOT_STARTED |
| EXP-94-17 | Altered extracted text | Byte-for-byte source comparison rejects extraction | NOT_STARTED |
| EXP-94-18 | Altered extracted text hash | SHA-256 validation rejects extraction | NOT_STARTED |
| EXP-94-19 | Repeated same extraction | Idempotent; one extraction row | NOT_STARTED |
| EXP-94-20 | Same extraction key but different text hash | Collision rejected | NOT_STARTED |
| EXP-94-21 | Update extraction row | Append-only trigger rejects update | NOT_STARTED |
| EXP-94-22 | Delete extraction row | Append-only trigger rejects delete | NOT_STARTED |
| EXP-94-23 | Append review decision | Review row and event recorded | NOT_STARTED |
| EXP-94-24 | Update review decision | Append-only trigger rejects update | NOT_STARTED |
| EXP-94-25 | Delete review decision | Append-only trigger rejects delete | NOT_STARTED |
| EXP-94-26 | Multiple reviews of one extraction | All decisions retained; no overwrite | NOT_STARTED |
| EXP-94-27 | Unsupported review decision | Repository rejects decision | NOT_STARTED |
| EXP-94-28 | Algorithm specification document | Section is tagged as algorithm candidate, not active algorithm | NOT_STARTED |
| EXP-94-29 | Skill specification document | Section is tagged as skill candidate, not executable skill | NOT_STARTED |
| EXP-94-30 | Ordinary architecture document | Section remains generic document candidate | NOT_STARTED |
| EXP-94-31 | Extractor metadata | Extractor key and version retained | NOT_STARTED |
| EXP-94-32 | Extracted payload | Semantic interpretation explicitly NOT_PERFORMED | NOT_STARTED |
| EXP-94-33 | Source document revision | Old extraction remains linked to old version | NOT_STARTED |
| EXP-94-34 | Query extractions by document/version | Stable source order returned | NOT_STARTED |
| EXP-94-35 | Candidate extraction without review | Not promoted to typed algorithm or skill | NOT_STARTED |
| EXP-94-36 | Review accepted for structuring | Eligible for next stage only; not verified | NOT_STARTED |
| EXP-94-37 | Existing memory_algorithms and memory_skills | Reused; no duplicate typed tables created | NOT_STARTED |
| EXP-94-38 | Full repository extraction | Counts and manifest reconciled before any completion claim | NOT_STARTED |
| EXP-94-39 | PHP lint and manual tests | Results recorded from actual local execution only | NOT_STARTED |
| EXP-94-40 | GitHub Actions policy | No CL workflow invoked | NOT_STARTED |

## Acceptance conditions

1. Every extraction is tied to an exact immutable document version and exact byte range.
2. Stored extraction text is byte-for-byte identical to its source range.
3. Repeated extraction is idempotent and historical extraction/review rows are append-only.
4. Extraction never means verification, approval, activation, or execution authorization.
5. Existing typed algorithm and skill projections are reused only at a later explicit structuring stage.
6. All 40 scenarios remain NOT_STARTED until manually executed and recorded.
