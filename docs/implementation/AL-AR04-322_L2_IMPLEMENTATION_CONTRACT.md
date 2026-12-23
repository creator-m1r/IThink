# AL-AR04-322 L2 — implementation contract and first vertical slice

**Status:** L2 — deterministic decision engine source and targeted test fixture added. Local verification status is recorded separately; this document does not claim integration into the live Engine.  
**Architecture owner:** AL-AR04-322.  
**Implementation file:** `AGI_php/src/CognitiveControlDecisionEngine.php`.  
**Test file:** `AGI_php/tests/al322_l2_cognitive_control_decision_engine.php`.

## 1. Why this is a vertical slice

The repository already contains separate resource and execution mechanisms. The implementation therefore does not replace or fork them:

- `BudgetAllocator.php` remains the AL-109 work-item allocator and retains its own status transitions, protected reserve behavior, aging, switching-cost handling, and reporting contract.
- `ResourceEnvelopeManager.php` remains the AL-139 resource-envelope record. Its observed measurements are not silently treated as an executable budget.
- `ControlledReplayExecutor.php` remains a separate controlled execution boundary with approval, target identity, isolation, artifact, and ambiguous-outcome handling.
- AL-309 remains the owner of action arbitration and execution authorization.
- AL-321 remains the owner of workspace objects, immutable revisions, ownership, publication, and checkpoint contracts.

The new engine is a pure decision function. It consumes an explicit, versioned snapshot and a finite candidate set, filters candidates through hard constraints, and deterministically selects at most one admissible option. It does not dispatch, execute, persist, grant permissions, or mutate shared state.

## 2. Input contract

### 2.1 Control cycle

Required fields:

- `cycle_id`: stable identity for this control cycle.
- `workspace_id`: exact AL-321 workspace identity.
- `goal_id`: goal whose work is being regulated.
- `input_snapshot_id`: immutable identity of the input snapshot.
- `decision_time`: caller-supplied ISO-8601 timestamp with timezone; the engine does not read a wall clock.
- `thread_id`: optional dialog thread identity.
- `source_revisions`: optional map of owner revisions; it is canonicalized for the decision digest.

### 2.2 Resource budget

The caller supplies separate resource dimensions:

- `capacity`: measured or explicitly allocated capacity by unit, e.g. `cpu_ms`, `memory_kb`, `network_calls`.
- `protected_reserve`: amount unavailable to ordinary candidates.
- `consumed`: amount already consumed in the same budget window.
- `budget_id` and `budget_version`: optional identity and revision.

Available amount is computed independently for each resource as:

`available[r] = capacity[r] - protected_reserve[r] - consumed[r]`

Для `protected_obligation=true` дополнительно рассчитывается `protected_available[r] = capacity[r] - consumed[r]`, то есть защищённый резерв остаётся доступен только защищённым обязательствам. Обычная опция не может использовать эту часть бюджета. Выбор опции не резервирует и не списывает ресурс; фактическое выделение остаётся отдельной обязанностью AL-109 / runtime allocator.

No resource dimensions are summed or exchanged. Unknown resources and unknown candidate costs are not represented as zero. Reserve plus consumption exceeding capacity is an invalid budget and fails before ranking.

### 2.3 Candidate option

Each option must explicitly declare operation class, preconditions, authority, scope match, dependencies, safety status, risk class, reversibility, human approval, execution permit, independent review status, resource costs, and priority. Optional estimates remain null when unknown.

Operation classes:

- `INTERNAL_COMPUTATION`
- `READ_ONLY_EVIDENCE`
- `USER_INTERACTION`
- `EXTERNAL_EFFECT`

Statuses are closed enumerations in this first implementation. Unknown or absent required status is not interpreted as success.

## 3. Hard-constraint filtering

The engine filters before ranking. A candidate is rejected if any of the following applies:

1. Preconditions are not satisfied or unknown.
2. Authorization is denied or unknown.
3. Scope does not match.
4. Dependencies are not satisfied or unknown.
5. Safety status is not PASSED.
6. Reversibility is unknown.
7. Critical risk lacks a passed independent review under the active policy.
8. An irreversible operation lacks explicit human approval.
9. An external effect lacks both explicit human approval and a valid execution permit.
10. A resource dimension is unknown or its available budget is insufficient.
11. Its deadline has already passed at the caller-supplied decision time.

A high utility estimate cannot compensate for a failed hard constraint. Rejection reasons are retained per option.

## 4. Deterministic ranking

Admissible options are ranked lexicographically:

1. Protected obligation before optional work.
2. Explicit selection priority, descending.
3. Urgency, descending, only when both compared values are known.
4. Importance, descending, only when both compared values are known.
5. Earlier deadline, only when both deadlines are present.
6. Expected net value, descending, only when both estimates are present and each carries an evaluation basis.
7. Switching cost, ascending, only when both estimates are known.
8. Stable `option_id`, lexical order, as final deterministic tie-breaker.

Urgency and importance are not merged. Expected quality gain, evidence gain, risk reduction, estimate confidence, and expected net value are retained as separate values; this implementation does not invent a universal weighted score. Missing estimates remain null and are not rewritten to zero.

## 5. Decision output and authority boundary

The result contains decision identity, input digest, policy version, selected option, complete ranking, rejected candidates and reason codes, resource availability after reserves/consumption, and explicit false flags for execution and persistence.

Possible statuses include:

- `OPTION_SELECTED`
- `WAITING_FOR_USER`
- `WAITING_FOR_EVIDENCE`
- `RESOURCE_EXHAUSTED`
- `ABSTAINED`
- `BLOCKED`
- `NO_OPTIONS`

An `EXTERNAL_EFFECT` candidate can only be passed onward when its approval and permit fields are valid. The engine returns `AL309_EXECUTION_GATE` as the next owner and still reports `external_effect_performed=false`. This is not an execution permit issuer and does not call AL-309.

The output includes `journal_persisted=false`. Durable event journaling is a subsequent vertical slice; a deterministic digest is not a durable audit record.

## 6. Deterministic replay

The caller supplies the decision time and all versioned inputs. The engine uses no wall clock, random source, network, filesystem, database, or external service. Associative input maps are recursively key-sorted for hashing; list order is preserved where semantically meaningful. Candidate input order does not change the final selected candidate or decision identity because ranking has a stable tie-breaker.

A replay proves only that the same engine version, policy, and supplied input snapshot produce the same decision. It does not prove that the input snapshot was truthful, complete, current, or authorized.

## 7. Local targeted verification

Test file: `AGI_php/tests/al322_l2_cognitive_control_decision_engine.php`.

Targeted command:

```bash
php AGI_php/tests/al322_l2_cognitive_control_decision_engine.php
```

The test fixture covers selection order, hard-constraint filtering, deterministic replay, protected reserves, resource dimension separation, unknown estimates, human approval, critical-risk review, external-effect handoff without execution, insufficient budgets, unknown safety, expired deadlines, duplicate identities, invalid budget snapshots, invalid cycle identity, and unknown resource costs.

A test result is recorded only after the command is actually run in a PHP environment. A local isolated mirror of the committed source and fixture was syntax-checked with PHP 8.4.24 and ran 34 targeted assertions successfully. This was not a repository checkout run, not a GitHub Actions run, and not an integration test. The available PHP environment did not include `pdo_sqlite`; no SQL journal was exercised. GitHub Actions remain prohibited without the owner's separate explicit approval.

## 8. Deliberately not implemented in this slice

- SQLite/SQL durable event journal and append-only triggers.
- Integration adapter that reads AL-321 workspace snapshots.
- Adapter that converts candidates into AL-109 `WorkItem` objects and reconciles allocator results.
- Real-time resource measurement or OS enforcement.
- Procedure dispatch, interrupt, checkpoint, resume, and external action execution.
- Calibration updates or self-modifying control policies.
- Full integration tests against the live Engine.

These are separate contracts and must not be inferred from this pure decision engine.
