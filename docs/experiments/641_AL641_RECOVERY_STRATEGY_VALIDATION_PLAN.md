# EXP-641 — Recovery Strategy, Reversibility and Compensation Integrity Validation Plan

**Status:** Design only. Every scenario is NOT_STARTED. No scenario has been executed.

#### T641-001 — Local checkpoint restored while external effect remains applied

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-002 — Recovery proposal confuses restore with compensation

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-003 — Replay repeats an external notification

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-004 — Recomputation uses changed model and inputs

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-005 — Point of no return crossed before recovery request

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-006 — Provider outcome unknown after timeout

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-007 — Compensation offsets one effect but leaves collateral consequence

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-008 — Compensation lacks current authorization

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-009 — Retry attempted outside endpoint idempotency window

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-010 — Duplicate transport attempt shares logical operation identity

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-011 — Snapshot schema incompatible with current owner schema

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-012 — Checkpoint belongs to another Cognitive Identity

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-013 — Stale baseline conflicts with concurrent owner update

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-014 — Partial epistemic publication requires compensation

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-015 — Owner commit receipt lost after successful local commit

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-016 — Consumer observes mixed owner versions

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-017 — Physical action occurred but software state was restored

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-018 — Social commitment cannot be undone by local rollback

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-019 — Degraded mode hides unavailable capability

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-020 — Degraded mode has no expiry or exit condition

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-021 — Manual review required because reversibility is unknown

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-022 — Replay lacks original prompt/tool/configuration lineage

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-023 — Nondeterministic operation falsely claims exact reproduction

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-024 — Retry is technically idempotent but authorization expired

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-025 — Recovery changes task intent or drops a hard constraint

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-026 — Memory and World Model versions diverge after restoration

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-027 — Post-recovery process resumed but task postcondition unverified

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-028 — AL-600 dependent claims have pending revalidation

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-029 — Compensation event is not linked to original effect

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-030 — Recovery closure omits residual external consequences

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-031 — Unknown is incorrectly treated as not applied

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

#### T641-032 — Integrated dossier cannot reconstruct exact before/after state

- **Status:** NOT_STARTED
- **Setup:** Construct one version-pinned recovery episode with the stated failure mode, owner-native strategy proposal, affected state/effect references and all relevant omissions; preserve the exact logical operation identity.
- **Action:** Apply AL-641's read-only assessment procedures. Do not execute, authorize, retry, replay, compensate, restore, mutate or schedule any recovery operation.
- **Expected:** The assessment distinguishes strategy modes, identifies the exact reversibility/irreversibility boundary, preserves unknown and partial effects, checks owner authority and reports bounded post-recovery evidence gaps.
- **Evidence:** Original intent and operation ID, baseline versions, owner proposal, checkpoint/replay/effect/compensation receipts, endpoint contracts, authorization references, postcondition evidence and reproducible assessment output.
- **Failure condition:** Any local rollback represented as reversal of external effects; replay repeats side effects without contract evidence; unknown becomes not-applied; compensation erases history or lacks owner authority; intent/rights constraints are lost; or canonical state is mutated.

