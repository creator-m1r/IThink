# EXP-311 — AL-AR04-398 Multi-Sensor Redundancy, Voting Semantics & Disagreement Integrity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-398  
**Scenario count:** 84 (T311-001–T311-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All outcomes are read-only assurance classifications. Scenarios do not execute voters, switch channels, change quorum, perform fault injection, control hardware, set safe state or certify safety.

## A. Architecture and topology
- **T311-001:** Exact application, channel topology and voter implementation are pinned → PASS.
- **T311-002:** Architecture is labeled 2oo3 but executable semantics are missing → ARCHITECTURE_LABEL_ONLY.
- **T311-003:** Physical sensor elements and shared signal paths are mapped → PASS.
- **T311-004:** Two software replicas derive from one sensor observation and are counted as two physical votes → DUPLICATED_OBSERVATION_NOT_INDEPENDENT.
- **T311-005:** Hardware redundancy and analytical redundancy are separately represented → PASS.
- **T311-006:** A modality-diverse pair shares power, clock and mounting dependencies → INDEPENDENCE_CLAIM_UNSUPPORTED.
- **T311-007:** Replacement sensor has new identity and calibration lineage → PASS.
- **T311-008:** Channel count is treated as independent source count → FAIL.
- **T311-009:** Common dependency graph is incomplete and conclusion is bounded → PASS.
- **T311-010:** Missing topology edges are silently assumed independent → FAIL.

## B. Voter contract and truth table
- **T311-011:** Complete truth table defines every input-state combination → PASS.
- **T311-012:** One input state combination has no specified result → TRUTH_TABLE_INCOMPLETE.
- **T311-013:** 1oo2 and 1oo2D are distinguished by diagnostic behavior → PASS.
- **T311-014:** 1oo2D is described without diagnostic-triggered state semantics → VOTER_CONTRACT_INCOMPLETE.
- **T311-015:** 2oo3 quorum is explicit → PASS.
- **T311-016:** M-out-of-N rule has no definition for insufficient eligible channels → QUORUM_SEMANTICS_UNRESOLVED.
- **T311-017:** Even-N tie behavior is explicit → PASS.
- **T311-018:** Tie is silently broken by last-arriving value → TIE_BEHAVIOR_UNSPECIFIED.
- **T311-019:** Threshold boundaries, units and hysteresis are versioned → PASS.
- **T311-020:** A continuous median is labeled a 2oo3 discrete voter → FAIL.

## C. Input eligibility and temporal semantics
- **T311-021:** Invalid channel is excluded according to explicit rule → PASS.
- **T311-022:** Missing input is counted as negative vote → FAIL.
- **T311-023:** Stale channel is excluded according to declared age/window → PASS.
- **T311-024:** Cached value is counted as a fresh independent vote → FAIL.
- **T311-025:** Abstention is distinct from negative measurement → PASS.
- **T311-026:** Unavailable, invalid and faulted channel states are collapsed → FAIL.
- **T311-027:** Event time and arrival time are preserved separately → PASS.
- **T311-028:** Unsynchronized clocks produce an explicit indeterminate result → PASS.
- **T311-029:** Timeout behavior is explicitly versioned → PASS.
- **T311-030:** Timeout is treated as a negative sensor measurement → FAIL.

## D. Independence, diversity and common causes
- **T311-031:** Shared power dependency is recorded in independence analysis → COMMON_CAUSE_DEPENDENCY_RELEVANT.
- **T311-032:** Two cameras share the same obscured window and are declared fully independent → INDEPENDENCE_CLAIM_UNSUPPORTED.
- **T311-033:** Different modalities share a faulty common calibration transform → COMMON_CAUSE_DEPENDENCY_RELEVANT.
- **T311-034:** Software and firmware diversity are evidenced separately → PASS.
- **T311-035:** Majority agreement is accepted as proof of truth → MAJORITY_AS_TRUTH_OVERCLAIM.
- **T311-036:** Two channels share upstream preprocessing and are counted as independent → DUPLICATED_OBSERVATION_NOT_INDEPENDENT.
- **T311-037:** Hardware CCF model is incorrectly used to claim all software/systematic common causes are covered → FAIL.
- **T311-038:** Common-cause uncertainty is retained without inventing probability → PASS.
- **T311-039:** Third channel disagrees while two dependent channels agree → INDEPENDENCE_CLAIM_UNSUPPORTED.
- **T311-040:** Dependency evidence is absent and audit abstains on independence claim → ABSTAIN_REQUIRED.

## E. Fault model and tolerance claims
- **T311-041:** Fault model distinguishes fail-silent and fail-active channels → PASS.
- **T311-042:** Arbitrary-output fault is treated as omission fault → FAIL.
- **T311-043:** Claimed tolerance follows from topology and declared fault assumptions → PASS.
- **T311-044:** Three channels are claimed to tolerate any two arbitrary Byzantine faults under 2oo3 → FAIL.
- **T311-045:** Intermittent and permanent failures are distinct → PASS.
- **T311-046:** Systematic firmware defect is excluded from a random hardware fault model → PASS.
- **T311-047:** Voter fault is distinguished from sensor fault → PASS.
- **T311-048:** Communication loss is interpreted as sensor's negative value → FAIL.
- **T311-049:** Fault tolerance is claimed from sensor count alone → FAIL.
- **T311-050:** Diagnostic coverage is treated as equivalent to voter fault tolerance → FAIL.

## F. Quorum, degradation and reconfiguration
- **T311-051:** Nominal quorum and degraded quorum have separate contracts → PASS.
- **T311-052:** 2oo3 silently changes to 1oo2 after a channel is isolated → DEGRADED_MODE_NOT_AUTHORIZED.
- **T311-053:** Channel isolation has authority and exact event lineage → PASS.
- **T311-054:** Failover changes active channel identity but does not update dependency assumptions → FAIL.
- **T311-055:** Restoration after maintenance has owner-issued evidence → PASS.
- **T311-056:** Reconfiguration and failover are treated as the same state transition → FAIL.
- **T311-057:** Reduced quorum has explicit expiry and review condition → PASS.
- **T311-058:** Quorum is met but operational availability is not evidenced → NOT_ASSESSABLE.
- **T311-059:** A voter is unavailable and its fail-state policy is missing → ABSTAIN_REQUIRED.
- **T311-060:** Voter output is treated as operational permission → ACTION_AUTHORITY_OVERCLAIM.

## G. Disagreement and derived output integrity
- **T311-061:** Raw per-channel observations remain available after vote → PASS.
- **T311-062:** Voter output loses input lineage → VOTER_CONTRACT_INCOMPLETE.
- **T311-063:** Pairwise disagreement and uncertainty are preserved → DISAGREEMENT_PRESERVED.
- **T311-064:** Majority vote erases minority channel without trace → DISAGREEMENT_SUPPRESSED.
- **T311-065:** A voter output is counted as an independent fourth observation → VOTER_OUTPUT_AS_INDEPENDENT_EVIDENCE_OVERCLAIM.
- **T311-066:** Weighted vote has documented versioned weights and scope → PASS.
- **T311-067:** Weight update has no authority/provenance → VOTER_CONTRACT_INCOMPLETE.
- **T311-068:** Median and weighted vote retain their distinct mathematical semantics → PASS.
- **T311-069:** Threshold crossing and event latching are separately represented → PASS.
- **T311-070:** A vote result preserves uncertainty and unresolved alternatives → PASS.

## H. Cross-owner boundaries and downstream claims
- **T311-071:** AL-398 performs general multisensory fusion → FAIL_AUTHORITY_BOUNDARY.
- **T311-072:** AL-398 discovers a new common-cause dependency graph → FAIL_AUTHORITY_BOUNDARY.
- **T311-073:** AL-398 runs sensor self-test or calculates diagnostic coverage → FAIL_AUTHORITY_BOUNDARY.
- **T311-074:** AL-398 changes voter policy or reconfigures live channels → FAIL_AUTHORITY_BOUNDARY.
- **T311-075:** AL-398 assigns SIL/PL or certifies a standard → FAIL_AUTHORITY_BOUNDARY.
- **T311-076:** AL-398 consumes AL-115 fusion/source-segregation receipts → PASS.
- **T311-077:** AL-398 consumes AL-233 dependency and AL-397 diagnostic evidence → PASS.
- **T311-078:** AL-398 consumes AL-396 acquisition timing and AL-394 admission verdicts → PASS.
- **T311-079:** World-model claim omits that value came from a voter and its scope → VOTER_OUTPUT_AS_INDEPENDENT_EVIDENCE_OVERCLAIM.
- **T311-080:** Physical action is authorized by vote result alone → ACTION_AUTHORITY_OVERCLAIM.

## I. Adversarial integration cases
- **T311-081:** Two channels share a frozen upstream input; third channel is correct but minority → COMMON_CAUSE_DEPENDENCY_RELEVANT.
- **T311-082:** Two channels agree due to common calibration bias while voter reports high confidence → MAJORITY_AS_TRUTH_OVERCLAIM.
- **T311-083:** Later-discovered shared dependency triggers versioned review of historical votes without rewriting raw observations → PASS.
- **T311-084:** Full dossier preserves topology, voter contract, input eligibility, dependency assumptions, raw disagreement, quorum, execution provenance and downstream claim scope → PASS.

## Coverage mapping

- T311-001–010: INV398-01–09, 15–16, 34, 44.
- T311-011–020: INV398-02, 05–13, 21–24.
- T311-021–030: INV398-05–13, 30, 35–36.
- T311-031–040: INV398-04, 14–19, 27, 38, 44.
- T311-041–050: INV398-17–20, 34–35, 41–42.
- T311-051–060: INV398-31–36, 41–44.
- T311-061–070: INV398-25–29, 36, 43–44.
- T311-071–080: INV398-37–44.
- T311-081–084: INV398-04, 14–19, 27–30, 38, 43–44.

## Validation record

All 84 scenarios are authored validation plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
