# AL-AR04-398 — Multi-Sensor Redundancy, Voting Semantics & Disagreement Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-397 · **Type:** read-only cross-owner redundancy/voter contract assurance audit  
**Research dossier:** 97 · **Validation plan:** EXP-311 (84 scenarios)  
**Maturity:** L1 specification. No sensor voter, fusion engine, safety controller, voting-policy optimizer, fault-tolerant controller or certification is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose and central question

AL-398 audits whether a declared multi-sensor redundancy architecture and its voting/selection semantics are faithfully represented, justified by evidence, valid under the declared fault assumptions, and preserved through downstream decisions.

Central question:

**When several sensor channels are redundant, what does their declared voting rule actually mean; which channels are eligible to participate; how are disagreement, unavailable channels, stale data, ties, common-cause dependencies and degraded quorum handled; and does the system overstate the result as independent confirmation or ground truth?**

The audit is read-only. It consumes owner-issued architecture, channel, voter, diagnostic, source-dependence, timing and decision records. It does not choose a voting policy, calculate safety integrity, fuse measurements, command actuators or place a system into a safe state.

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-398 boundary |
|---|---|---|
| AL-114 | Sensor transduction, measurement quality, profiles, artifacts and calibration inputs | Consumes channel measurement/quality records; does not requalify sensors |
| AL-115 | Multisensory causal binding, reliability-weighted integration, source segregation and fusion benefit/harm | Consumes binding/source-dependence/fusion receipts; AL-398 audits discrete redundancy/voter contract semantics, not general multisensory fusion |
| AL-145 | Causal fault diagnosis, fault trees, interaction hypotheses, repair governance | Consumes fault hypotheses and diagnostic receipts; does not diagnose or repair |
| AL-173 | Embodiment, sensorimotor mapping, sensor health, self-test and calibration | Consumes sensor health and calibration evidence |
| AL-233 | Hidden dependency graphs, critical components, common-cause candidates and minimal cut sets | Consumes dependency-graph snapshots; does not determine voter-specific quorum or output semantics |
| AL-345 | Cross-model degradation and shared-cause diagnosis | Consumes cross-model degradation signals; does not audit sensor voter contracts |
| AL-394 | Perceptual evidence-to-world-state admission and source integrity | Consumes observation admission verdicts; does not define redundancy architecture |
| AL-395 | Action-conditioned sensory origin and reafference lineage | Consumes action-origin receipts; does not define voting policy |
| AL-396 | Acquisition schedule, sampling, delivery and temporal coverage | Consumes acquisition/timestamp/coverage evidence; does not vote |
| AL-397 | Sensor self-test, diagnostic coverage and latent-fault integrity | Consumes diagnostic-test coverage and latent-fault evidence; does not determine quorum or voter semantics |
| AL-050 / AL-054 / AL-074 / AL-130 / AL-182 | Evidence identity, source dependence, persistence, immutable trace and replay | Remain canonical provenance and storage owners |
| AL-112 / AL-128 / AL-141 / 00V | Authority, risk policy, planning, control and physical execution | Retain all authority to approve and execute a response |

**AL-398 owns only:** read-only assurance that a declared redundancy/voting contract has explicit input eligibility, logical semantics, fault assumptions, timing, disagreement and degraded-mode behavior, and that actual voter outputs and downstream claims conform to that contract.

**Explicitly out of scope:**
- multisensory causal binding, probabilistic fusion, reliability weighting or general source segregation (AL-115);
- hidden dependency discovery, general common-cause graph construction or minimal cut-set analysis (AL-233);
- causal fault diagnosis, repair, intervention or root-cause attribution (AL-145);
- sensor self-test, diagnostic coverage estimation, calibration, drift correction or sensor health changes (AL-114/173/397);
- acquisition scheduling, sampling, timestamp synchronization or missing-data reconstruction (AL-396);
- selecting, optimizing, learning or changing a voting policy;
- executing a voter, controlling hardware, switching channels or commanding a safe state;
- assigning SIL/PL, calculating PFH/PFDavg without an authorized validated model, certifying standards compliance or accepting risk;
- treating majority agreement as proof of truth, independence or measurement accuracy.

## 3. Architectural gap

Existing owners address sensor quality, source dependence, multisensory fusion, hidden dependencies, diagnostic coverage and general fault diagnosis. The remaining cross-owner seam is **whether the discrete redundancy contract itself is well-defined and whether its observed implementation and downstream interpretation match that contract**.

Examples of failures:
1. A 2oo3 declaration is implemented as two-of-three without defining what happens when one channel is invalid or stale.
2. A 1oo2 arrangement is described as “two independent sensors” although both channels share one physical sensing element, reference, power supply, mounting or acquisition path.
3. A 1oo2D architecture is represented as ordinary 1oo2 while its diagnostic channel state and fault response are omitted.
4. A 2oo3 majority is used when two channels share a common-mode fault and the third is diverse; numerical majority may then select the wrong value.
5. An unavailable channel is silently counted as a vote, as a negative vote, or removed from the denominator without a declared rule.
6. A tie in an even-numbered M-out-of-N system is resolved by an undocumented fallback.
7. A median estimator is described as a 2oo3 voter although its semantics differ for continuous-valued measurements.
8. A threshold crossing is voted without preserving hysteresis, deadband, time-window or event-latching semantics.
9. Two channels agree because they share upstream preprocessing or duplicated data, yet agreement is counted as independent confirmation.
10. A channel with invalid calibration or diagnostic state still participates in the vote.
11. A channel's output is fresh, but its underlying observation is cached or time-misaligned.
12. The voter output hides the original disagreement and prevents later diagnosis.
13. A degraded 2oo3 system continues as 1oo2 without a separately approved degraded-mode contract.
14. Channel replacement changes identity, calibration, firmware or physical diversity, but the original voter assumptions remain in force.
15. A fail-safe response and fail-operational response are conflated.
16. A fail-silent channel and a channel that actively produces a wrong value are treated identically.
17. A voter reports VALID while its own implementation, configuration or timing evidence is missing.
18. The voting output is treated as an independent fourth sensor observation.
19. A majority of model-derived values is mistaken for multiple physical measurements.
20. A vote is treated as a safety authorization rather than a bounded evidence result.

## 4. Core distinctions

1. **Redundancy vs diversity:** duplication and diversity provide different protections.
2. **Channel count vs independent evidence count:** N channels do not imply N independent sources.
3. **Hardware redundancy vs analytical redundancy:** duplicate sensors differ from model-derived consistency checks.
4. **1oo2 vs 1oo2D:** diagnostic semantics and fault response must be explicit.
5. **2oo3 vs median:** discrete voting and continuous robust estimation are not interchangeable.
6. **M-out-of-N vs threshold logic:** quorum semantics differ from thresholding individual measurements.
7. **Vote vs fusion:** a discrete decision rule is not general probabilistic integration.
8. **Agreement vs correctness:** agreement can result from common-mode error.
9. **Disagreement vs fault localization:** disagreement does not identify which channel is wrong.
10. **Fault detection vs fault isolation:** detecting inconsistency does not locate the failed channel.
11. **Valid channel vs eligible vote:** channel health and task-specific vote eligibility are distinct.
12. **Unavailable vs invalid vs abstaining:** these states have different logical consequences.
13. **Stale vs absent:** stale data are not fresh votes.
14. **No vote vs negative vote:** abstention is not a contrary measurement.
15. **Quorum vs availability:** a mathematical quorum does not itself establish operational availability.
16. **Quorum vs safety:** sufficient votes do not automatically authorize an action.
17. **Fail-safe vs fail-operational:** a system may prefer safe shutdown or continued operation depending on approved requirements.
18. **Fail-silent vs fail-active:** a silent fault and an arbitrary/wrong output have different voter consequences.
19. **Symmetric vs asymmetric error costs:** false positive and false negative consequences may differ.
20. **Majority vs weighted majority:** weights require declared semantics, provenance and validation.
21. **Fixed vs dynamic threshold:** changing thresholds require explicit version and authorization.
22. **Static vs temporal voting:** sample-by-sample, windowed, persistence and sequence rules differ.
23. **Synchronous vs asynchronous voting:** timing alignment and lateness rules must be explicit.
24. **Event time vs arrival time:** late delivery does not redefine when a measurement was acquired.
25. **Voting window vs acquisition window:** these intervals are not interchangeable.
26. **Common cause vs correlated observation:** correlation creates a hypothesis, not a confirmed causal explanation.
27. **Shared environment vs independent modality:** physical diversity does not remove all environmental dependencies.
28. **Common software vs diverse hardware:** hardware diversity may still share software/configuration defects.
29. **Diagnostic coverage vs voter tolerance:** diagnostics and voting tolerate/detect different failure classes.
30. **Detected fault vs removed channel:** isolation requires a separate authorized state transition.
31. **Degraded quorum vs nominal quorum:** the required vote count and assumptions may change only under an approved contract.
32. **Reconfiguration vs failover:** a reconfiguration changes voter semantics; failover may change active channel identity.
33. **Voter output vs raw observation:** the output is derived evidence and must retain lineage.
34. **Vote result vs world-state claim:** a voted value is not a complete world model.
35. **Voter PASS vs implementation correctness:** conformance evidence is required for the exact voter version.
36. **Declared architecture vs realized architecture:** diagrams and labels do not prove actual wiring or execution.
37. **Independence claim vs independence evidence:** independence requires documented assumptions and evidence.
38. **Fault containment vs fault tolerance:** continuing service does not prove a fault was contained.
39. **Redundancy benefit vs common-cause exposure:** adding channels may not improve reliability under shared failures.
40. **Read-only audit vs safety certification:** AL-398 validates evidence boundaries, not regulatory compliance.

## 5. Formal audit case and input contracts

Audit case:

`A = (audit_id, cognitive_identity, application_context, safety_requirement_owner, redundancy_architecture_snapshot, channel_set, voter_snapshot, evidence_cutoff, owner_snapshots)`

Channel record:

`C = (channel_id, physical_sensor_id, sensing_element_id, modality, measurement_path, firmware, configuration, calibration_ref, diagnostic_ref, clock_domain, acquisition_ref, health_state, task_validity_scope, eligibility_state, provenance)`

Redundancy architecture:

`R = (architecture_id, topology, N, M, voting_semantics, required_quorum, fault_model, independence_assumptions, diversity_claims, common_cause_refs, fail_state_policy_ref, degraded_mode_policy_ref, version)`

Voter contract:

`V = (voter_id, implementation_version, configuration_version, input_ports, eligibility_rule, stale_rule, invalid_rule, abstention_rule, quorum_rule, tie_rule, temporal_window, threshold_or_operator, hysteresis, output_semantics, failure_behavior, authority_ref)`

Vote execution record:

`E = (vote_event_id, voter_ref, input_channel_refs, input_observation_refs, event_times, arrival_times, input_states, excluded_inputs, vote_contributions, result, confidence_or_margin_if_defined, timeout_state, execution_trace, provenance)`

Disagreement record:

`D = (disagreement_id, channel_values, channel_states, time_alignment, pairwise_discrepancies, dependency_snapshot, alternative_explanations, unresolved_channels, consumer_exposure, owner_receipts)`

These are audit input shapes, not replacement schemas. Canonical owners may use other names. AL-398 maps to authoritative records and does not create a second sensor registry, voter implementation, safety case or event ledger.

## 6. End-to-end audit lifecycle

1. Pin exact Cognitive Identity, application context, architecture and voter versions, channel identities, evidence cutoff and owner snapshots.
2. Resolve the declared safety/operational requirement and authority owner; do not infer requirements from architecture labels.
3. Resolve physical channel topology: sensing elements, interfaces, signal paths, power, clocks, firmware, preprocessing and communication.
4. Distinguish hardware redundancy, modality diversity and analytical redundancy.
5. Consume AL-233 dependency graph and common-cause candidates; preserve unknown and unmodeled dependencies.
6. Consume AL-114/173/397 channel quality, calibration and diagnostic states.
7. Consume AL-396 acquisition, timestamp and freshness receipts.
8. Resolve the exact voter logic, truth table, M/N semantics, threshold, hysteresis, time window, timeout and tie behavior.
9. Reconstruct per-event input eligibility and every excluded/abstaining input.
10. Verify that invalid, unavailable, stale, bypassed and faulted channels are treated according to the contract.
11. Reconcile nominal quorum, degraded quorum and reconfiguration states with separately approved policies.
12. Check the effect of common-cause and dependent failures on the declared fault assumptions; do not compute unsupported probabilities.
13. Compare actual voter execution trace and result with the declared contract and exact implementation/configuration.
14. Preserve raw channel observations and pairwise disagreement before any derived vote.
15. Check whether a majority, weighted vote or median is misrepresented as independent evidence or ground truth.
16. Check asymmetric false-positive/false-negative costs and owner-approved tie/fail behavior.
17. Trace voter result to downstream world-state claims and physical action proposals.
18. Verify that the vote result did not silently grant authorization or change operational mode.
19. Emit bounded read-only conformance dossier with unresolved assumptions, disagreement, evidence age and owner routes.

## 7. Algorithms AL398.01–AL398.36

### AL398.01 — Pin exact redundancy assurance case
Bind application context, architecture, channel set, voter implementation/configuration, requirement owner, evidence cutoff and canonical owner snapshots.

### AL398.02 — Resolve physical channel topology
Map sensor device, sensing element, transducer, signal conditioning, ADC, processor, firmware, clock, power, communication and consumer path. Preserve unresolved edges.

### AL398.03 — Classify redundancy type
Distinguish physical duplication, diverse sensing, spatial redundancy, temporal repetition, analytical redundancy and software/model replication.

### AL398.04 — Resolve declared voting architecture
Pin 1oo1, 1oo2, 1oo2D, 2oo3, M-out-of-N, weighted voting, median, threshold or custom logic. Labels alone are insufficient; require the executable semantics.

### AL398.05 — Reconstruct truth table and quorum semantics
For each allowed input state combination, resolve output, quorum, tie, abstention, invalid and timeout behavior. Unknown rows remain unknown.

### AL398.06 — Resolve channel eligibility contract
Map health, calibration, diagnostic coverage, task validity, freshness, source provenance and authority-owned isolation state to eligible/ineligible/unknown vote states.

### AL398.07 — Audit unavailable, invalid and abstaining inputs
Ensure no-vote, invalid-vote, negative-vote and missing-vote states are not conflated.

### AL398.08 — Audit stale and asynchronous input handling
Compare event-time, arrival-time, clock domain, lateness, timeout and temporal window semantics. Cached values are not new votes.

### AL398.09 — Audit discrete vs continuous voter semantics
Distinguish event/threshold voting from continuous-valued median, trimmed mean, weighted estimation and probabilistic fusion.

### AL398.10 — Audit threshold, deadband and hysteresis
Verify units, boundary inclusivity, hysteresis, debounce, persistence and reset behavior against the exact declared contract.

### AL398.11 — Audit tie and indeterminate outcomes
Check even-N ties, exact threshold boundaries, conflicting states and insufficient quorum. Do not invent a default winner.

### AL398.12 — Audit diagnostic-aware voter semantics
Check whether diagnostic status changes vote eligibility, raises an alarm, causes abstention or invokes a declared degraded mode. Consume AL-397 evidence; do not re-evaluate tests.

### AL398.13 — Audit common-cause dependency assumptions
Consume AL-233 graph and AL-397/AL-173 evidence. Identify shared dependencies relevant to the fault assumptions without discovering or proving new causes.

### AL398.14 — Audit independence and diversity claims
Check physical, electrical, software, firmware, calibration, clock, mounting, environmental, installation, maintenance and data-processing diversity evidence.

### AL398.15 — Audit shared observation and derived-data duplication
Ensure duplicated frames, copied values, shared upstream measurements and model-derived outputs are not counted as separate physical sensor votes.

### AL398.16 — Audit common-mode bias and agreement traps
Check whether channels can agree under a shared bias, saturation, frozen input, wrong unit, calibration error or shared preprocessing defect.

### AL398.17 — Audit voter fault model
Resolve fail-silent, fail-active, arbitrary output, stuck-at, omission, commission, timing, Byzantine-like and systematic/configuration fault assumptions as applicable. Do not assume one model covers all.

### AL398.18 — Audit fault-tolerance claim against declared model
Check whether the claimed tolerated number/type of failures follows from the actual topology and assumptions. Do not infer safety integrity from channel count.

### AL398.19 — Audit nominal and degraded quorum distinction
Verify that reduced quorum or channel removal is explicitly specified, approved and time-bounded. A nominal architecture cannot silently degrade into another.

### AL398.20 — Audit reconfiguration and failover lineage
Trace detection, authorization, state transition, active channel set, voter version and return-to-service evidence as separate events.

### AL398.21 — Audit 1oo2 / 1oo2D semantics
Verify whether the architecture is ordinary dual-channel selection or includes diagnostics and diagnostic-triggered behavior. Require explicit contract and evidence.

### AL398.22 — Audit 2oo3 and M-out-of-N semantics
Check threshold, eligible input count, quorum, tie and failure assumptions. Majority is not treated as source independence.

### AL398.23 — Audit weighted-vote semantics
Resolve weight origin, normalization, update authority, task scope, evidence age, calibration and whether weights are fixed or dynamic. Unjustified weights are unsupported.

### AL398.24 — Audit asymmetric error and tie policy
Consume owner-declared consequence/risk policy. Preserve different costs for false acceptance, false rejection, spurious trip and missed detection.

### AL398.25 — Audit voter implementation conformance evidence
Pin code/build/configuration, truth-table or formal verification artifacts, test coverage, execution trace and version. Do not run or certify voter implementation.

### AL398.26 — Audit voter output provenance
Ensure every output references input observations, input states, exclusions, vote contributions, implementation version and decision time.

### AL398.27 — Audit disagreement preservation
Retain per-channel values, quality, uncertainty, time alignment, pairwise differences and unresolved alternatives after a vote.

### AL398.28 — Audit disagreement-to-diagnosis handoff
Route discrepancies and fault candidates to AL-145/397/233 without assigning a root cause or selecting repair.

### AL398.29 — Audit voter output vs world-state admission
Check that AL-394/113 downstream claims preserve voter scope and do not upgrade a derived vote into an independent observation.

### AL398.30 — Audit voter output vs action authorization
Check that a voted result cannot by itself authorize physical action, bypass risk policy or alter safe state.

### AL398.31 — Audit channel replacement and maintenance changes
Check whether replacement changes physical identity, firmware, calibration, mounting, modality, dependencies or diversity assumptions and whether voter contract review is required.

### AL398.32 — Audit temporal persistence and event latching
Verify persistence windows, consecutive-sample rules, reset conditions, event latching and delayed/late observations.

### AL398.33 — Audit failure of voter or communication path
Distinguish voter failure, communication failure, missing input, timeout, invalid result and sensor failure. Preserve fail-state policy ownership.

### AL398.34 — Audit architecture claims under dependency uncertainty
If dependency graph, channel independence or fault model is incomplete, constrain conclusions to the known topology and report NOT_ASSESSABLE for unsupported claims.

### AL398.35 — Assemble redundancy/voter discrepancy dossier
Aggregate contract mismatch, unsupported independence, common-mode exposure, invalid vote participation, quorum ambiguity, stale data, hidden disagreement and downstream overclaim.

### AL398.36 — Emit bounded read-only voter assurance verdict
Return exact architecture/voter version, topology, input eligibility, truth-table coverage, quorum semantics, assumptions, dependencies, disagreement and downstream scope.

## 8. Invariants INV398-01–INV398-44

- **INV398-01:** Every audit pins exact application, architecture, channel, voter, implementation and configuration identities.
- **INV398-02:** Declared architecture labels never substitute for executable voter semantics.
- **INV398-03:** Physical redundancy, modality diversity, temporal repetition and analytical redundancy remain distinct.
- **INV398-04:** Channel count is never equated with independent evidence count.
- **INV398-05:** Every input state has explicit eligibility semantics.
- **INV398-06:** Unavailable, invalid, stale, abstaining and negative inputs remain distinct.
- **INV398-07:** Missing or unknown input is not silently counted as a negative vote.
- **INV398-08:** Event time and arrival time remain distinct.
- **INV398-09:** Cached or duplicated observations do not create new physical votes.
- **INV398-10:** Truth table, quorum, tie, timeout and abstention semantics are explicit.
- **INV398-11:** Discrete voting and continuous-valued estimation/fusion are not conflated.
- **INV398-12:** Threshold, units, deadband, hysteresis and persistence rules are versioned.
- **INV398-13:** Even-N ties and insufficient quorum remain explicit outcomes.
- **INV398-14:** Majority agreement is not proof of truth or source independence.
- **INV398-15:** Common-cause dependencies remain visible and may invalidate independence assumptions.
- **INV398-16:** Physical, software, firmware, calibration, clock, environment and preprocessing diversity require separate evidence.
- **INV398-17:** Redundancy architecture fault model is explicit and scoped.
- **INV398-18:** Fail-silent, fail-active, arbitrary, omission, commission and timing faults are not conflated.
- **INV398-19:** Fault-tolerance claims follow from the declared topology and fault model.
- **INV398-20:** Diagnostic coverage is not substituted for voter fault tolerance.
- **INV398-21:** 1oo2 and 1oo2D semantics remain distinct.
- **INV398-22:** 2oo3 and M-out-of-N quorum semantics are explicit.
- **INV398-23:** Weighted voting requires justified, versioned and scoped weights.
- **INV398-24:** Asymmetric error costs are supplied by the responsible risk/requirement owner.
- **INV398-25:** Voter implementation and configuration conformance evidence are exact-version-bound.
- **INV398-26:** Actual voter execution is compared with the declared contract without executing it.
- **INV398-27:** Raw observations and per-channel disagreement are preserved.
- **INV398-28:** A voter output is a derived result, not an independent sensor observation.
- **INV398-29:** Voter output provenance includes all input and exclusion lineage.
- **INV398-30:** Invalid or stale channels cannot silently participate in a vote.
- **INV398-31:** Degraded quorum requires a separate explicit approved contract.
- **INV398-32:** Reconfiguration, failover, channel isolation and restoration remain separate state transitions.
- **INV398-33:** Channel replacement triggers review of affected independence/diversity assumptions.
- **INV398-34:** Voter failure and sensor failure remain distinct.
- **INV398-35:** Communication timeout is not interpreted as a sensor's negative measurement.
- **INV398-36:** Temporal windows, event latching and reset rules are explicit.
- **INV398-37:** AL-398 consumes AL-115 fusion/source receipts; it does not implement general fusion.
- **INV398-38:** AL-398 consumes AL-233 dependency snapshots; it does not discover general hidden dependencies.
- **INV398-39:** AL-398 consumes AL-397 diagnostic coverage; it does not run self-tests or calculate diagnostic coverage.
- **INV398-40:** AL-398 consumes AL-396 acquisition and timing evidence; it does not schedule or synchronize acquisition.
- **INV398-41:** AL-398 does not diagnose root causes, repair, reconfigure or command physical systems.
- **INV398-42:** AL-398 does not assign SIL/PL, certify standards or accept risk.
- **INV398-43:** Voter output never grants action authority or operational permission.
- **INV398-44:** Missing assumptions yield bounded/unknown verdicts; history is immutable and corrections are versioned.

## 9. Ten transient read-only projections

1. **RedundancyArchitectureProjection:** application, topology, N/M, declared redundancy type, requirement owner and version.
2. **PhysicalChannelTopologyProjection:** sensor elements, signal paths, power, clocks, firmware, processing and communication.
3. **VoterContractProjection:** exact truth table, eligibility, quorum, tie, timeout, threshold, hysteresis and output semantics.
4. **ChannelEligibilityProjection:** health, calibration, diagnostic, freshness, task validity and owner-issued eligibility states.
5. **DependencyAndDiversityProjection:** shared dependencies, common-cause candidates, independence assumptions and diversity evidence from AL-233/397/173.
6. **VoteExecutionTraceProjection:** inputs, excluded channels, vote contributions, execution trace and exact voter version.
7. **DisagreementPreservationProjection:** per-channel values, uncertainty, time alignment, pairwise disagreement and unresolved alternatives.
8. **DegradedModeAndReconfigurationProjection:** nominal/degraded quorum, channel isolation, failover, authority and restoration lineage.
9. **DownstreamVoterClaimProjection:** voter output handoff to perception, world model, decision and action proposals with scope.
10. **RedundancyVoterIntegrityDossierProjection:** bounded conformance verdict, unsupported claims, assumptions, missing evidence and owner routes.

All projections are transient and read-only. They do not create a second sensor registry, voter, fusion engine, safety case or event ledger.

## 10. Verdict vocabulary

**Architecture and contract**
- `VOTER_CONTRACT_EXPLICIT_FOR_SCOPE`
- `VOTER_CONTRACT_INCOMPLETE`
- `ARCHITECTURE_LABEL_ONLY`
- `TRUTH_TABLE_INCOMPLETE`
- `QUORUM_SEMANTICS_UNRESOLVED`
- `TIE_BEHAVIOR_UNSPECIFIED`
- `ELIGIBILITY_RULE_UNSPECIFIED`
- `VOTER_IMPLEMENTATION_VERSION_UNPINNED`

**Inputs and evidence**
- `VOTE_INPUT_ELIGIBLE`
- `VOTE_INPUT_EXCLUDED_BY_CONTRACT`
- `VOTE_INPUT_INVALID`
- `VOTE_INPUT_STALE`
- `VOTE_INPUT_UNAVAILABLE`
- `VOTE_INPUT_ABSTAINED`
- `DUPLICATED_OBSERVATION_NOT_INDEPENDENT`
- `INDEPENDENCE_CLAIM_UNSUPPORTED`
- `COMMON_CAUSE_DEPENDENCY_RELEVANT`
- `DIVERSITY_EVIDENCE_INCOMPLETE`

**Execution and interpretation**
- `VOTER_EXECUTION_CONFORMS_FOR_SCOPE`
- `VOTER_EXECUTION_CONFORMANCE_UNVERIFIED`
- `VOTER_RESULT_QUORUM_MET`
- `VOTER_RESULT_QUORUM_NOT_MET`
- `VOTER_RESULT_TIE`
- `VOTER_RESULT_INDETERMINATE`
- `VOTER_RESULT_CONTRACT_MISMATCH`
- `DEGRADED_MODE_NOT_AUTHORIZED`
- `DISAGREEMENT_PRESERVED`
- `DISAGREEMENT_SUPPRESSED`
- `VOTER_OUTPUT_AS_INDEPENDENT_EVIDENCE_OVERCLAIM`
- `MAJORITY_AS_TRUTH_OVERCLAIM`
- `ACTION_AUTHORITY_OVERCLAIM`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts are evidence classifications for one declared application, architecture, voter version and time scope. They are not safety certification, a device-health score, a probability of correctness or permission to operate.

Scenario-local conformance labels `PASS` and `FAIL` are permitted in EXP-311 only; they are not global accuracy scores.

## 11. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- physical channel topology or voter implementation cannot be pinned;
- the requirement owner or intended fail-state semantics are missing;
- architecture label is supplied without truth table or executable semantics;
- channel eligibility or stale/invalid input behavior is unknown;
- independence/diversity is claimed but shared dependencies are unresolved;
- actual voter execution cannot be bound to exact version/configuration;
- tie, timeout, quorum or degraded-mode behavior is unspecified;
- the voter output cannot be traced to raw channel observations;
- channel replacement or maintenance invalidates assumptions without review;
- downstream consumer requests safety or truth claims beyond the evidence;
- a physical action would require authority not represented in the audit inputs.

## 12. Research-derived principles and limits

### 12.1 Redundancy benefits depend on assumptions

IEC 61508-6 Annex D discusses common-cause failure modeling and limitations of hardware beta-factor methods, including the fact that hardware CCF models do not account for all systematic/software common causes. IEC 61508-2 and ISO 13849-1 tie diagnostic coverage to failure modes and rates, not channel count alone.

**AL-398 implication:** channel count, independence, diagnostic coverage and fault tolerance are separate claims. Hardware-only common-cause models cannot be silently generalized to software/configuration/systematic dependencies.

### 12.2 Sensor agreement can be correlated

Studies of redundant sensor systems show that correlation between channel deviations affects diagnostic coverage and availability. Redundant channels may share process variation, aging, environment, reference or installation dependencies.

**AL-398 implication:** agreement is not automatically independent corroboration. Preserve dependence assumptions and disagreement evidence.

### 12.3 Voting architecture is application-dependent

1oo2, 1oo2D, 2oo3 and other M-out-of-N structures encode different fault tolerance, availability and response semantics. The choice depends on the system's requirements, failure model, diagnostics and common-cause assumptions.

**AL-398 implication:** a topology name is not a complete contract. The exact truth table, input eligibility, degraded behavior, time semantics and owner-issued response policy are required.

### 12.4 Diversity reduces some common causes but does not eliminate them

Different sensing principles can reduce selected common-mode vulnerabilities, while shared power, mounting, environment, communication, calibration or software may remain common.

**AL-398 implication:** diversity is multi-dimensional and evidence-bound. No single diversity label establishes full independence.

### 12.5 Majority is not truth

A majority can be wrong if failures are correlated, if two channels share an erroneous source, or if the third channel is the only valid one. Majority logic is a declared decision rule under assumptions, not an epistemic proof.

**AL-398 implication:** the voter result remains derived evidence with explicit source lineage and unresolved disagreement.

### 12.6 Limits of transfer

The cited standards and research motivate explicit engineering distinctions. AL-398 does not:
- establish a universal best voting architecture;
- calculate a validated PFH/PFDavg or SIL/PL;
- certify IEC 61508, IEC 61511, ISO 13849 or ISO 26262 compliance;
- determine a safe state or accept operational risk;
- prove sensor independence from agreement alone;
- replace FMEA/FMEDA/FTA, system safety engineering or authorized verification;
- implement or control a real voter.

## 13. Acceptance criteria

1. Exact redundancy architecture, channels and voter implementation are pinned.
2. Truth table, quorum, eligibility, tie, timeout, temporal and degraded-mode semantics are explicit.
3. Channel health, diagnostic state, calibration, freshness and task validity are independently evidenced.
4. Shared dependencies and diversity assumptions are explicit and sourced from canonical owners.
5. Vote execution is traceable to raw inputs and exact implementation/configuration.
6. Disagreement and excluded inputs remain preserved.
7. Majority/weighted vote/median semantics are not conflated.
8. Voter output is not treated as independent evidence, ground truth or action authorization.
9. Missing evidence yields bounded uncertainty/abstention.
10. AL-398 remains read-only and does not replace canonical owner responsibilities.

## 14. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
