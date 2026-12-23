# AL-626 — Cognitive Outcome Evidence Producer–Verifier Separation Invariants and Projections

All invariants constrain a read-only assessment. They are not a runtime verification control or proof of correctness.

## 1. Invariants

### outcome identity

- **INV-626-001:** Every assessment binds to one exact artifact, task result or external outcome revision.
- **INV-626-002:** A 'latest result' alias is not an acceptable subject identity.
- **INV-626-003:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-004:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-005:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-006:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-007:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-008:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-009:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-010:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### producer lineage

- **INV-626-011:** Every contributor and transformation is visible.
- **INV-626-012:** Unknown contributors prevent a complete lineage claim.
- **INV-626-013:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-014:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-015:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-016:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-017:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-018:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-019:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-020:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### verifier identity

- **INV-626-021:** The evaluator, method, authority and result are explicit.
- **INV-626-022:** Producer narrative is not an independent verification record.
- **INV-626-023:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-024:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-025:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-026:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-027:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-028:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-029:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-030:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### independence dimensions

- **INV-626-031:** Role, method, implementation, oracle, data, environment, custody, authority, incentives, timing and information flow are separately assessed.
- **INV-626-032:** No scalar independence score or agent-count shortcut is permitted.
- **INV-626-033:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-034:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-035:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-036:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-037:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-038:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-039:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-040:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### normative oracle

- **INV-626-041:** Correctness is judged against an authoritative, versioned source.
- **INV-626-042:** Producer-generated expected answers cannot alone establish correctness.
- **INV-626-043:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-044:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-045:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-046:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-047:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-048:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-049:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-050:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### criteria freezing

- **INV-626-051:** Pre-existing acceptance criteria are distinguished from post hoc criteria.
- **INV-626-052:** Outcome-dependent criteria changes are disclosed and approved.
- **INV-626-053:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-054:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-055:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-056:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-057:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-058:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-059:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-060:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### evaluator exposure

- **INV-626-061:** Blinding and information exposure are documented.
- **INV-626-062:** Unknown exposure is not called blinded.
- **INV-626-063:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-064:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-065:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-066:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-067:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-068:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-069:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-070:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### execution separation

- **INV-626-071:** Shared infrastructure and common failure domains are recorded.
- **INV-626-072:** A second process on the same host is not presumed independent.
- **INV-626-073:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-074:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-075:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-076:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-077:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-078:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-079:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-080:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### data leakage

- **INV-626-081:** Training, tuning, validation and locked evaluation data are distinguished.
- **INV-626-082:** Unknown contamination limits the conclusion.
- **INV-626-083:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-084:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-085:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-086:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-087:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-088:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-089:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-090:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### reproducibility

- **INV-626-091:** Exact inputs, environment, dependencies, versions and nondeterminism are bound.
- **INV-626-092:** Repeatability does not imply truth.
- **INV-626-093:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-094:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-095:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-096:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-097:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-098:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-099:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-100:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### diverse checks

- **INV-626-101:** Differential and metamorphic methods expose their shared assumptions.
- **INV-626-102:** Agreement of correlated methods is not independent corroboration.
- **INV-626-103:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-104:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-105:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-106:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-107:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-108:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-109:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-110:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### formal proof boundary

- **INV-626-111:** Theorem, axioms, checker, trusted base and claim binding remain explicit.
- **INV-626-112:** A proof does not establish its premises or implementation correspondence.
- **INV-626-113:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-114:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-115:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-116:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-117:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-118:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-119:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-120:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### oracle fitness

- **INV-626-121:** False-positive, false-negative and blind-spot risks are assessed.
- **INV-626-122:** Passing tests under a defective oracle is not proof.
- **INV-626-123:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-124:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-125:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-126:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-127:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-128:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-129:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-130:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### evaluation coverage

- **INV-626-131:** Tested partitions, boundaries, contexts, exclusions and stopping rules are explicit.
- **INV-626-132:** Aggregate coverage cannot hide a missing mandatory case.
- **INV-626-133:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-134:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-135:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-136:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-137:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-138:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-139:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-140:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### adversarial challenge

- **INV-626-141:** Counterexample attempts and limits are preserved.
- **INV-626-142:** No found counterexample is not proof of universal absence.
- **INV-626-143:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-144:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-145:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-146:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-147:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-148:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-149:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-150:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### conflicting findings

- **INV-626-151:** Every evaluator disagreement remains visible.
- **INV-626-152:** Majority vote cannot erase material disagreement.
- **INV-626-153:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-154:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-155:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-156:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-157:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-158:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-159:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-160:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### self-evidence

- **INV-626-161:** Self-checks and producer-originated evidence are labeled accurately.
- **INV-626-162:** Self-attestation alone cannot satisfy independent verification.
- **INV-626-163:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-164:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-165:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-166:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-167:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-168:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-169:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-170:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### evaluator conflicts

- **INV-626-171:** Incentives, design responsibility and reporting freedom are assessed.
- **INV-626-172:** Disclosure alone does not remove a conflict.
- **INV-626-173:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-174:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-175:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-176:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-177:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-178:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-179:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-180:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### human review

- **INV-626-181:** Competence, access, time, authority and ability to reject are required.
- **INV-626-182:** A signature alone is not meaningful review.
- **INV-626-183:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-184:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-185:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-186:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-187:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-188:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-189:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-190:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### external review

- **INV-626-191:** Required independence level follows canonical owner policy and integrity level.
- **INV-626-192:** Producer cannot waive a mandatory external assessment.
- **INV-626-193:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-194:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-195:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-196:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-197:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-198:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-199:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-200:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### evidence custody

- **INV-626-201:** Evaluated bytes and later claimed bytes are bound by lineage and identity.
- **INV-626-202:** Artifact substitution invalidates the prior verifier result.
- **INV-626-203:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-204:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-205:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-206:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-207:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-208:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-209:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-210:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### revision binding

- **INV-626-211:** Producer, oracle, evaluator, toolchain and environment versions are pinned.
- **INV-626-212:** Material revision mismatch makes the result stale.
- **INV-626-213:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-214:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-215:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-216:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-217:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-218:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-219:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-220:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### outcome layer separation

- **INV-626-221:** Artifact conformance, task success, physical effect and safety remain distinct.
- **INV-626-222:** A passing artifact test does not prove a real-world outcome.
- **INV-626-223:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-224:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-225:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-226:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-227:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-228:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-229:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-230:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### failure taxonomy

- **INV-626-231:** Producer, oracle, evaluator, environment, harness and dependency failures are distinct.
- **INV-626-232:** Ambiguous failure remains unresolved.
- **INV-626-233:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-234:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-235:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-236:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-237:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-238:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-239:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-240:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### bounded conclusion

- **INV-626-241:** The conclusion is no stronger than the oracle, evidence, coverage and independence allow.
- **INV-626-242:** No universal confidence score hides a critical missing dimension.
- **INV-626-243:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-244:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-245:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-246:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-247:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-248:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-249:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-250:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.

### challenge and appeal

- **INV-626-251:** Challenges preserve standing, original findings and independent disposition.
- **INV-626-252:** Correction never erases dissent or prior evidence.
- **INV-626-253:** Every conclusion retains exact owner, subject, revision, claim and intended-use anchors.
- **INV-626-254:** Producer lineage, evaluator lineage, oracle and acceptance criteria remain distinguishable.
- **INV-626-255:** Evidence source, derivation method, environment, data and common-cause dependencies remain visible.
- **INV-626-256:** Unknown, missing, stale, contradictory and inaccessible evidence never becomes independent corroboration.
- **INV-626-257:** The conclusion is bounded by scope, version, coverage, oracle fitness and required independence dimensions.
- **INV-626-258:** Self-attestation and producer-originated checks remain explicitly labeled.
- **INV-626-259:** Canonical owners retain artifact, execution, proof, witness, authority and assurance-case decisions.
- **INV-626-260:** No local assessment may execute code, alter an artifact, issue a command or authorize an action.


## 2. Read-only projections

- **VIEW-626-01 — Outcome assurance subject and claim binding:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-02 — Producer contribution and transformation map:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-03 — Verifier identity and evaluation anchor:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-04 — Multidimensional producer-verifier independence:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-05 — Normative outcome oracle contract:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-06 — Acceptance-criteria provenance and freeze state:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-07 — Evaluator exposure and blinding assessment:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-08 — Execution environment separation:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-09 — Data provenance and leakage assessment:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-10 — Reproducibility and exact rerun contract:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-11 — Differential and metamorphic check portfolio:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-12 — Formal proof and checker trust boundary:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-13 — Test oracle fitness assessment:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-14 — Evaluation coverage and exclusion profile:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-15 — Adversarial challenge and counterexample record:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-16 — Conflicting verifier findings:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-17 — Producer-generated self-evidence classification:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-18 — Evaluator conflict-of-interest assessment:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-19 — Human reviewer qualification and authority:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-20 — Independent assessment requirement:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-21 — Evaluation evidence custody and lineage:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-22 — Exact revision and version binding:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-23 — Artifact/task/physical outcome layer separation:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-24 — Evaluation failure and partial-success taxonomy:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-25 — Bounded outcome assurance conclusion:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.
- **VIEW-626-26 — Published outcome assurance handoff:** canonical subject and claim anchors, producer and verifier lineage, oracle and criteria revisions, independence dimensions, evidence and custody references, coverage, conflicts, limitations, reviewer disposition, conclusion scope and expiry. Read-only; no verification execution or owner-record mutation.

## 3. Global invariants

- One unified cognitive identity is preserved. Logical separation of methods and evidence paths is not a demand for multiple autonomous minds.
- Independence is claim-relative and multidimensional, never inferred from agent count or interface boundaries.
- A producer may perform self-checks, but self-checks remain self-evidence unless a distinct basis is demonstrated.
- A verifier must have an explicit oracle or explain why the result remains indeterminate.
- The verifier cannot silently change the artifact or expected-result criteria it evaluates.
- Formal, statistical, human, physical and external evidence retains its own claim scope and limitations.
- No single result or scalar score can conceal a mandatory missing verifier dimension.
- AL-626 does not create a second verifier, result registry, evidence store, proof checker, test runner, agent team or authorization service.
