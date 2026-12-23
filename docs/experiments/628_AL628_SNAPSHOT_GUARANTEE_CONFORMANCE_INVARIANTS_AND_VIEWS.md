# AL-628 — Snapshot Guarantee Conformance Invariants and Read-Only Views

These invariants constrain documentary assessment of owner-declared snapshot guarantees. They do not imply that any implementation currently conforms.

## 1. Invariants

### scope and identity

- **INV-628-001:** SGAC declares exact owner, operation, object scope and assessment purpose.
- **INV-628-002:** The owner and implementation are canonically identified.
- **INV-628-003:** The assessed endpoint, replica and intermediary path are explicit.
- **INV-628-004:** The guarantee is bounded to the pinned implementation and configuration.
- **INV-628-005:** A generic consistency label without scope is insufficient.
- **INV-628-006:** A missing owner or implementation identity yields UNKNOWN.
- **INV-628-007:** Assessment scope is immutable for one profile revision.
- **INV-628-008:** Optional test dimensions cannot be silently treated as mandatory passes.
- **INV-628-009:** The profile exposes all scope exclusions.
- **INV-628-010:** No read-only assessment mutates owner state.

### declared model normalization

- **INV-628-011:** The owner declaration is preserved separately from normalized model semantics.
- **INV-628-012:** Every model label references a normative definition.
- **INV-628-013:** Incomparable models are never ordered by an invented scalar rank.
- **INV-628-014:** A local phrase such as strong consistency is not sufficient by itself.
- **INV-628-015:** Legal histories are explicit for the named model.
- **INV-628-016:** Allowed anomalies are recorded separately from forbidden anomalies.
- **INV-628-017:** Operation scope accompanies every model statement.
- **INV-628-018:** Model mapping version is pinned.
- **INV-628-019:** Ambiguous model terminology yields MODEL_UNRESOLVED.
- **INV-628-020:** Normalization never strengthens the owner's original claim.

### guarantee dimension separation

- **INV-628-021:** Each consistency dimension is assessed independently.
- **INV-628-022:** Single-object linearizability does not imply multi-object serializability.
- **INV-628-023:** Snapshot isolation is not treated as serializability.
- **INV-628-024:** Causal consistency does not imply a global total order.
- **INV-628-025:** Session guarantees are scoped to declared sessions.
- **INV-628-026:** Read-your-writes is not generalized across clients.
- **INV-628-027:** Durability is not inferred from read consistency.
- **INV-628-028:** Availability is not inferred from consistency.
- **INV-628-029:** Bounded staleness carries explicit units and bounds.
- **INV-628-030:** Unknown dimensions remain UNKNOWN.

### failure model

- **INV-628-031:** The failure model is explicit and versioned.
- **INV-628-032:** Node crash behavior is assessed separately from network partition behavior.
- **INV-628-033:** Clock skew assumptions are bounded.
- **INV-628-034:** Replica lag and failover are represented.
- **INV-628-035:** Process pause and restart are distinct fault classes.
- **INV-628-036:** Delayed, reordered and duplicated messages are considered where relevant.
- **INV-628-037:** Backup restore is not assumed to preserve live consistency semantics.
- **INV-628-038:** Unmodeled failures limit the verdict.
- **INV-628-039:** Failure schedule is linked to each test history.
- **INV-628-040:** No guarantee extends beyond tested or formally justified assumptions.

### configuration binding

- **INV-628-041:** The configuration digest is bound to the verdict.
- **INV-628-042:** Replication and quorum policy are captured.
- **INV-628-043:** Read/write consistency flags are captured.
- **INV-628-044:** Replica routing and fallback behavior are captured.
- **INV-628-045:** Cache and invalidation layers are recorded.
- **INV-628-046:** Feature flags and migration state are pinned.
- **INV-628-047:** Topology changes trigger reassessment.
- **INV-628-048:** Uncaptured configuration yields CONFIGURATION_UNBOUND.
- **INV-628-049:** Evidence cannot transfer silently between environments.
- **INV-628-050:** The configuration binding is independently reviewable.

### operation history

- **INV-628-051:** Every operation has invocation and completion boundaries where required.
- **INV-628-052:** Operation type and arguments are retained.
- **INV-628-053:** Client/session identity is explicit.
- **INV-628-054:** Result distinguishes success, failure, timeout and unknown.
- **INV-628-055:** Version tokens are preserved without reinterpretation.
- **INV-628-056:** Read-from dependencies are recorded when available.
- **INV-628-057:** Incomplete histories are never treated as complete legal histories.
- **INV-628-058:** History parser version is pinned.
- **INV-628-059:** Retries and duplicate operations remain visible.
- **INV-628-060:** History integrity is independently checked.

### oracle definition

- **INV-628-061:** The checker tests the exact declared consistency model.
- **INV-628-062:** Forbidden anomaly predicates are explicit.
- **INV-628-063:** Checker limitations and state-space bounds are documented.
- **INV-628-064:** Unknown observations are not coerced into success.
- **INV-628-065:** Checker version and configuration are pinned.
- **INV-628-066:** The oracle is not silently changed after seeing a counterexample.
- **INV-628-067:** A checker pass is bounded to observed histories.
- **INV-628-068:** Model implication claims are formally justified or omitted.
- **INV-628-069:** Malformed histories yield INCONCLUSIVE.
- **INV-628-070:** Oracle fitness is separately assessed.

### evidence independence

- **INV-628-071:** Producer and verifier dependencies are mapped.
- **INV-628-072:** Shared implementation dependencies are disclosed.
- **INV-628-073:** Shared clock/control-plane/data-path risks are assessed.
- **INV-628-074:** A separate process is not automatically independent.
- **INV-628-075:** Owner self-tests are distinguished from independent tests.
- **INV-628-076:** External reviewer competence and scope are recorded.
- **INV-628-077:** AL-626 independence semantics are reused.
- **INV-628-078:** Evidence correlation is not averaged away.
- **INV-628-079:** Missing independence evidence limits verdict strength.
- **INV-628-080:** Conflicted independent results remain visible.

### test matrix

- **INV-628-081:** Every required dimension has explicit coverage status.
- **INV-628-082:** Coverage cells bind owner version and configuration.
- **INV-628-083:** Mandatory gaps prevent full conformance.
- **INV-628-084:** Not-applicable cells require a rationale.
- **INV-628-085:** Test workload class is explicit.
- **INV-628-086:** Failure combinations are not omitted without reason.
- **INV-628-087:** One pass does not close unrelated matrix cells.
- **INV-628-088:** Coverage changes create a new matrix revision.
- **INV-628-089:** No single coverage percentage hides critical gaps.
- **INV-628-090:** All untested cells remain visible.

### workload representativeness

- **INV-628-091:** Workload operation mix is declared.
- **INV-628-092:** Concurrency level and duration are recorded.
- **INV-628-093:** Partition/key distribution is represented.
- **INV-628-094:** Transaction shape matches claimed scope.
- **INV-628-095:** Session dependencies are represented.
- **INV-628-096:** Retry and timeout behavior is included.
- **INV-628-097:** Production-like claims require production-relevant evidence.
- **INV-628-098:** Synthetic fixtures are labelled synthetic.
- **INV-628-099:** Workload blind spots are stated.
- **INV-628-100:** Representativeness cannot be inferred from sample size alone.

### checker fitness

- **INV-628-101:** The checker implements the named model semantics.
- **INV-628-102:** Checker parser and history normalizer are versioned.
- **INV-628-103:** Search truncation is disclosed.
- **INV-628-104:** False-positive and false-negative risks are documented.
- **INV-628-105:** Known checker limitations bound the verdict.
- **INV-628-106:** Independent fixtures test the checker itself.
- **INV-628-107:** Counterexample replay is preserved.
- **INV-628-108:** An incomplete history yields INCONCLUSIVE.
- **INV-628-109:** Checker output is not treated as formal proof.
- **INV-628-110:** Checker qualification is separate from system conformance.

### observed histories

- **INV-628-111:** Every finding references exact history artifacts.
- **INV-628-112:** A valid counterexample is preserved unchanged.
- **INV-628-113:** One in-scope counterexample refutes the universal claim within scope.
- **INV-628-114:** No counterexample in finite tests does not prove universal correctness.
- **INV-628-115:** Observed and inferred anomalies are separated.
- **INV-628-116:** Clock uncertainty is propagated to the checker.
- **INV-628-117:** Incomplete traces remain incomplete.
- **INV-628-118:** Contradictory checker results are escalated.
- **INV-628-119:** Findings retain exact test environment identity.
- **INV-628-120:** Owner state is never mutated by assessment.

### availability durability

- **INV-628-121:** Availability is assessed independently.
- **INV-628-122:** Acknowledged-write durability is assessed independently.
- **INV-628-123:** Recovery point is explicit where applicable.
- **INV-628-124:** Recovery time is explicit where applicable.
- **INV-628-125:** Read availability during partition is scoped.
- **INV-628-126:** Successful read does not prove durability.
- **INV-628-127:** Successful write acknowledgement does not prove replica visibility.
- **INV-628-128:** Durability after restart requires evidence.
- **INV-628-129:** Unknown availability is not a consistency failure by itself.
- **INV-628-130:** No cross-dimension inference is permitted.

### clock assumptions

- **INV-628-131:** Clock domain and source are explicit.
- **INV-628-132:** Clock offset and drift bounds are recorded.
- **INV-628-133:** Timestamp precision is preserved.
- **INV-628-134:** Monotonic and wall clocks are distinguished.
- **INV-628-135:** Logical clocks are not interpreted as physical duration.
- **INV-628-136:** Version vectors preserve partial order.
- **INV-628-137:** Wall-clock order alone does not establish causality.
- **INV-628-138:** Clock discontinuity triggers reassessment.
- **INV-628-139:** Unknown time mapping yields CLOCK_ASSUMPTION_UNVERIFIED.
- **INV-628-140:** AL-595/207 retain canonical temporal semantics.

### replica and cache path

- **INV-628-141:** The complete read path is identified.
- **INV-628-142:** Leader and follower semantics are distinguished.
- **INV-628-143:** Replica routing and fallback are recorded.
- **INV-628-144:** Cache consistency and invalidation are separately assessed.
- **INV-628-145:** Replica lag is not hidden by a strong storage-engine claim.
- **INV-628-146:** Read repair is not treated as instantaneous visibility.
- **INV-628-147:** A bypassed intermediary limits the verdict.
- **INV-628-148:** Path changes trigger reassessment.
- **INV-628-149:** Stale-read options are explicitly scoped.
- **INV-628-150:** AL-568 retains retrieval/index behavior.

### multi-object boundary

- **INV-628-151:** Single-object and multi-object guarantees are separated.
- **INV-628-152:** Cross-partition reads are tested separately.
- **INV-628-153:** Atomic visibility of multi-object writes is explicit.
- **INV-628-154:** Write skew is checked where relevant.
- **INV-628-155:** Predicate and phantom behavior are scoped.
- **INV-628-156:** Read-only transaction snapshot semantics are explicit.
- **INV-628-157:** One key's linearizability is not generalized to all keys.
- **INV-628-158:** Partition-level guarantees do not imply global transaction guarantees.
- **INV-628-159:** Unverified cross-object behavior remains UNKNOWN.
- **INV-628-160:** AL-627 transaction publication remains a separate concern.

### causal and session semantics

- **INV-628-161:** Causal dependencies are owner-declared or observed.
- **INV-628-162:** Read-from relations are preserved.
- **INV-628-163:** Session identity and boundaries are explicit.
- **INV-628-164:** Read-your-writes is scoped to the supported session.
- **INV-628-165:** Monotonic reads are tested across routing changes.
- **INV-628-166:** Causal consistency is not confused with sequential consistency.
- **INV-628-167:** Timestamps alone do not create causal edges.
- **INV-628-168:** Missing dependencies yield CAUSALITY_UNVERIFIABLE.
- **INV-628-169:** Concurrent operations may remain incomparable.
- **INV-628-170:** No second causal graph store is created.

### failover and recovery

- **INV-628-171:** Failover is a separate test dimension.
- **INV-628-172:** Leader changes are bound to exact topology.
- **INV-628-173:** Replica catch-up is observed.
- **INV-628-174:** Stale replica rejoin is tested where relevant.
- **INV-628-175:** Process restart is distinct from node replacement.
- **INV-628-176:** Backup restore is separately scoped.
- **INV-628-177:** Membership change triggers reassessment.
- **INV-628-178:** Pre-failover pass does not imply post-failover pass.
- **INV-628-179:** Unknown recovery state remains UNKNOWN.
- **INV-628-180:** No recovery operation is executed by this specification.

### version and schema drift

- **INV-628-181:** Binary/build digest is pinned.
- **INV-628-182:** API/schema revision is pinned.
- **INV-628-183:** Storage engine version is pinned.
- **INV-628-184:** Dependency versions are recorded where material.
- **INV-628-185:** Feature flags are bound.
- **INV-628-186:** Material migration triggers reassessment.
- **INV-628-187:** Version mismatch yields VERSION_UNBOUND.
- **INV-628-188:** Old evidence remains historical, not current proof.
- **INV-628-189:** Compatibility transfer requires explicit evidence.
- **INV-628-190:** No schema registry is created.

### validity and expiry

- **INV-628-191:** Every verdict has a validity envelope.
- **INV-628-192:** Evidence expiry is explicit.
- **INV-628-193:** Release changes trigger review.
- **INV-628-194:** Topology changes trigger review.
- **INV-628-195:** Known incidents can invalidate a profile.
- **INV-628-196:** Checker changes trigger compatibility review.
- **INV-628-197:** Threat/failure model changes trigger review.
- **INV-628-198:** Expired evidence is STALE.
- **INV-628-199:** A prior pass is not perpetual proof.
- **INV-628-200:** Review scheduling does not renew a verdict automatically.

### contradictory evidence

- **INV-628-201:** All material evidence is preserved.
- **INV-628-202:** Evidence is scoped to exact version and environment.
- **INV-628-203:** A valid counterexample cannot be outvoted by unrelated passes.
- **INV-628-204:** Scope mismatch is distinguished from contradiction.
- **INV-628-205:** Checker disagreement remains CONFLICTED until resolved.
- **INV-628-206:** Owner documentation does not erase observed violation.
- **INV-628-207:** Reproduction failure does not erase original evidence.
- **INV-628-208:** No majority vote substitutes for model analysis.
- **INV-628-209:** Conflict disposition references AL-521 where relevant.
- **INV-628-210:** No history is rewritten to make evidence agree.

### verdict and ceiling

- **INV-628-211:** Every verdict names exact scope.
- **INV-628-212:** Every verdict names exact implementation/configuration.
- **INV-628-213:** Every verdict lists mandatory coverage.
- **INV-628-214:** Every verdict names checker and oracle.
- **INV-628-215:** Every verdict states independence limitations.
- **INV-628-216:** Every verdict exposes excluded guarantees.
- **INV-628-217:** DECLARED_ONLY is not CONFORMS.
- **INV-628-218:** INCONCLUSIVE is not PASS.
- **INV-628-219:** No verdict certifies general correctness or truth.
- **INV-628-220:** Conclusion ceiling is immutable for that profile revision.

### handoff

- **INV-628-221:** AL-614 consumes exact SGCR revision.
- **INV-628-222:** AL-615 remains owner of reasoning input use.
- **INV-628-223:** AL-626 retains general producer/verifier separation.
- **INV-628-224:** AL-602 retains assurance receipt authority.
- **INV-628-225:** AL-627 transaction capability is not read consistency.
- **INV-628-226:** No consumer may strengthen the guarantee during handoff.
- **INV-628-227:** Missing acknowledgement remains pending.
- **INV-628-228:** Handoff includes validity and drift triggers.
- **INV-628-229:** Owner authority remains canonical.
- **INV-628-230:** No duplicate registry or store is created.

### audit and reproducibility

- **INV-628-231:** Assessment can be reconstructed from pinned artifacts.
- **INV-628-232:** History hashes and versions are retained by their owners.
- **INV-628-233:** Checker and model definitions are pinned.
- **INV-628-234:** Fault schedule is preserved.
- **INV-628-235:** Reviewer identity and scope are recorded.
- **INV-628-236:** Unresolved gaps remain visible.
- **INV-628-237:** Replay does not mutate source systems.
- **INV-628-238:** Missing artifact yields AUDIT_INCOMPLETE.
- **INV-628-239:** No shadow event ledger is created.
- **INV-628-240:** Audit bundle preserves the conclusion ceiling.

### liveness and escalation

- **INV-628-241:** Review deadlines are explicit.
- **INV-628-242:** Timeout does not imply conformance.
- **INV-628-243:** Retry exhaustion yields suspended/review state.
- **INV-628-244:** Material drift triggers escalation.
- **INV-628-245:** Owner silence does not renew validity.
- **INV-628-246:** Escalation authority is checked.
- **INV-628-247:** Resource exhaustion preserves partial findings.
- **INV-628-248:** Retest request does not execute tests.
- **INV-628-249:** AL-420 may sequence workflow only.
- **INV-628-250:** Terminal closure requires every mandatory review obligation.

### reviewer accountability and evidence custody

- **INV-628-251:** Every conformance conclusion identifies the reviewer role and review scope.
- **INV-628-252:** A reviewer cannot silently alter the declared consistency model after inspecting results.
- **INV-628-253:** Evidence custody identifies the producer, collector, transformation and verifier.
- **INV-628-254:** Raw operation histories remain distinguishable from normalized checker input.
- **INV-628-255:** Every transformation of a history records tool version, parameters and omissions.
- **INV-628-256:** Evidence access and retention restrictions survive export and independent review.
- **INV-628-257:** A reviewer conflict of interest or dependence on the owner is disclosed.
- **INV-628-258:** A verdict is not upgraded solely because a review was completed.
- **INV-628-259:** Reassessment preserves the prior verdict and records the superseding reason.
- **INV-628-260:** Closure identifies residual uncertainty, untested scope and the next material drift trigger.

## 2. Read-only projections

- **VIEW-628-01 — Assessment scope and canonical owner identity:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-02 — Implementation, build and configuration binding:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-03 — Owner-declared snapshot guarantee profile:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-04 — Normalized consistency model and legal histories:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-05 — Guarantee dimension matrix:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-06 — Failure model and fault assumptions:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-07 — Topology, replica and cache path:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-08 — Operation history contract and history integrity:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-09 — Forbidden anomaly and legal-history oracle:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-10 — Producer/verifier independence map:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-11 — Conformance test matrix and coverage gaps:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-12 — Workload representativeness assessment:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-13 — Checker fitness and conclusion limits:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-14 — Observed conformance findings:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-15 — Availability, durability and consistency separation:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-16 — Clock and temporal assumption assessment:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-17 — Replica/cache routing conformance:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-18 — Multi-object and transaction boundary assessment:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-19 — Causal and session guarantee assessment:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-20 — Failover and recovery conformance:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-21 — Implementation/schema drift report:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-22 — Conformance validity and expiry envelope:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-23 — Conflicting evidence and counterexample dossier:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-24 — Per-dimension bounded conformance verdict:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-25 — AL-614/AL-626 capability handoff receipt:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.
- **VIEW-628-26 — Audit reconstruction, liveness and escalation:** canonical owner and implementation references; SGAC revision; declared and normalized model; operation/data scope; configuration digest; topology; failure assumptions; histories; checker/oracle; independence dependencies; test coverage; findings; validity/expiry; drift; verdict and conclusion ceiling. Read-only; no snapshot acquisition, owner mutation, test execution or guarantee promotion.

## 3. Global invariants

- AL-614 remains the owner of task-scoped context consistency; AL-615 remains the owner of reasoning input binding.
- AL-060/546/595/600/613 remain the owners of their respective historical reconstruction, continuity, temporal and trajectory responsibilities.
- AL-628 evaluates the owner guarantee contract, not the truth of the underlying knowledge.
- A declaration is not evidence of implementation conformance.
- A finite test pass is not a universal proof.
- A single valid in-scope counterexample refutes the corresponding universal guarantee claim within that scope.
- Consistency, availability, durability, fault tolerance and performance are separate dimensions.
- Guarantee model labels are not placed on a single scalar hierarchy.
- No second snapshot store, event log, context assembler, checker service, test runner, fault injector, clock service or authorization system is created.
- No runtime test, production operation, database mutation, CI or GitHub Actions workflow is part of this stage.
