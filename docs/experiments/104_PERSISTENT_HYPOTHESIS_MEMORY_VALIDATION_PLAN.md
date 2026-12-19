# EXP-104 — Persistent Hypothesis and Evidence Memory Validation

**Contract:** ALG-LOGIC-004  
**Status:** NOT_STARTED. No local PHP or SQLite execution is claimed.  
**Automation:** GitHub Actions (CL) prohibited without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-104-01 | Register valid hypothesis | Version 1 and current head created atomically | NOT_STARTED |
| EXP-104-02 | Duplicate hypothesis ID | Unique constraint rejects registration | NOT_STARTED |
| EXP-104-03 | Empty hypothesis ID | Input rejected | NOT_STARTED |
| EXP-104-04 | Empty statement | Input rejected | NOT_STARTED |
| EXP-104-05 | Invalid scope/assumptions/predictions/falsifiers type | Input rejected | NOT_STARTED |
| EXP-104-06 | Register with omitted optional arrays | Empty arrays persisted explicitly in content | NOT_STARTED |
| EXP-104-07 | Revise with expected current version | New full immutable version appended | NOT_STARTED |
| EXP-104-08 | Revise with stale expected version | STALE_HYPOTHESIS_VERSION; no row changes | NOT_STARTED |
| EXP-104-09 | Revision changes statement | Prior version remains byte-for-byte unchanged | NOT_STARTED |
| EXP-104-10 | Revision changes status explicitly | Head advances and status event is recorded | NOT_STARTED |
| EXP-104-11 | Revision omits status | Existing lifecycle status retained | NOT_STARTED |
| EXP-104-12 | Unsupported lifecycle status | Input rejected | NOT_STARTED |
| EXP-104-13 | Direct UPDATE of version row | Append-only trigger rejects it | NOT_STARTED |
| EXP-104-14 | Direct DELETE of version row | Append-only trigger rejects it | NOT_STARTED |
| EXP-104-15 | Direct DELETE of hypothesis head | Trigger rejects it | NOT_STARTED |
| EXP-104-16 | Record VERIFIED evidence | Full source and observation metadata persisted | NOT_STARTED |
| EXP-104-17 | Record UNKNOWN evidence | UNKNOWN remains UNKNOWN | NOT_STARTED |
| EXP-104-18 | NOT_OBSERVED_WITHOUT_CAPABILITY | State remains distinct; no negative inference | NOT_STARTED |
| EXP-104-19 | NOT_COLLECTED evidence | State remains distinct; no negative inference | NOT_STARTED |
| EXP-104-20 | Duplicate evidence ID | Unique constraint rejects second record | NOT_STARTED |
| EXP-104-21 | Invalid evidence review status | Input rejected | NOT_STARTED |
| EXP-104-22 | Invalid observation state | Input rejected | NOT_STARTED |
| EXP-104-23 | Link evidence to exact hypothesis version | Link and audit event committed atomically | NOT_STARTED |
| EXP-104-24 | Link to unknown hypothesis version | Foreign key rejects link | NOT_STARTED |
| EXP-104-25 | Link to unknown evidence | Foreign key rejects link | NOT_STARTED |
| EXP-104-26 | Duplicate link ID | Unique constraint rejects duplicate | NOT_STARTED |
| EXP-104-27 | Two coders disagree | Both links remain independently queryable | NOT_STARTED |
| EXP-104-28 | Link evidence to older hypothesis version | Historical relation remains addressable | NOT_STARTED |
| EXP-104-29 | Direct UPDATE/DELETE of evidence | Append-only triggers reject mutation | NOT_STARTED |
| EXP-104-30 | Direct UPDATE/DELETE of evidence link | Append-only triggers reject mutation | NOT_STARTED |
| EXP-104-31 | Store valid ACH matrix report | Complete snapshot and normalized cells stored atomically | NOT_STARTED |
| EXP-104-32 | Matrix references unknown hypothesis version | Transaction rolls back entirely | NOT_STARTED |
| EXP-104-33 | Matrix references unknown evidence | Transaction rolls back entirely | NOT_STARTED |
| EXP-104-34 | Matrix contains missing coding cell | Cell stored with MISSING_CODING and empty assignments | NOT_STARTED |
| EXP-104-35 | Duplicate matrix ID/version | Unique constraint rejects rewrite | NOT_STARTED |
| EXP-104-36 | Retrieve matrix snapshot | Exact report, hash and cell rows returned | NOT_STARTED |
| EXP-104-37 | Direct UPDATE/DELETE of matrix snapshot/cell | Append-only triggers reject mutation | NOT_STARTED |
| EXP-104-38 | Same hypothesis requested at historical version | Exact prior content returned | NOT_STARTED |
| EXP-104-39 | List hypotheses by lifecycle status | Only current heads matching status returned | NOT_STARTED |
| EXP-104-40 | Audit event content modified | Append-only trigger rejects mutation | NOT_STARTED |
| EXP-104-41 | SQLite foreign keys disabled | Repository constructor/configuration re-enables them | NOT_STARTED |
| EXP-104-42 | Concurrent revision with same expected version | Exactly one succeeds; stale writer fails | NOT_STARTED |
| EXP-104-43 | Standalone SQLite smoke harness | Registration, revision, stale-write rejection, evidence linking, immutability and matrix round-trip pass | NOT_STARTED |
| EXP-104-44 | Restore an earlier hypothesis version | Historical content is appended as a new current version; intervening history remains intact | NOT_STARTED |

## Acceptance

- [ ] Hypothesis versions are append-only and fully reconstructable.
- [ ] Current-head updates use optimistic concurrency.
- [ ] Evidence, observation state, source dependence and review state are preserved.
- [ ] Links point to exact hypothesis versions and evidence IDs.
- [ ] Matrix snapshots retain the full report and every normalized cell.
- [ ] Failed matrix persistence leaves no partial snapshot or cells.
- [ ] Audit events are append-only and carry canonical payload hashes.
- [ ] No truth promotion, automatic falsification, ranking or execution authority is introduced.
- [ ] All 44 scenarios are manually executed before changing validation status.
