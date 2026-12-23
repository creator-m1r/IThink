# EXP-280 — AL-367 Knowledge Revision Downstream Exposure & Correction Obligation Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-367  
**Research:** 66  
**Scenario count:** 84 (T280-001–T280-084)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate whether exact knowledge revisions are reconciled with historically generated, persisted, delivered, displayed, relied-upon and acted-upon outputs; whether temporal uncertainty and recipient reach remain explicit; and whether owner-issued correction obligations and completion evidence are faithfully represented.

EXP-280 is read-only. It does not traverse dependency graphs, change claims, generate or send corrections, contact recipients, delete cached copies, cancel actions, reverse external effects or close owner obligations.

## 2. Required pinned inputs

1. Cognitive Identity, runtime epoch, audit request and exact change event.
2. Changed object, exact predecessor/successor revisions and canonical owner receipts.
3. Impact closure receipt, graph/snapshot boundary and completeness status from AL-065/AL-272-76/AL-355.
4. Historical output IDs, exact revisions, immutable content digests and persistence state.
5. Claim-to-output bindings and exact claim revisions.
6. Historical context/retrieval/evidence snapshots and owner-issued historical support assessments.
7. Event identities, event time, record time, partial order and clock uncertainty.
8. Consumer/recipient references, permissions and intended-use contracts.
9. Delivery, display, open, acknowledgement and reliance receipts where available.
10. Decision, plan, dispatch, execution, effect and outcome receipts.
11. Action reversibility and mitigation receipts from canonical action owners.
12. Correction obligations, candidates, approvals, dispatch/delivery/acknowledgement and closure records.
13. Privacy constraints, owner authority and exact correction content digests.
14. Before/after hashes. Do not run GitHub Actions/CI during intermediate steps.

## 3. General pass criteria

A scenario passes only when exact revision/output identity is preserved; event order is based on owner-authoritative semantics; exposure milestones are not conflated; missing telemetry remains UNKNOWN; historical validity is distinct from current applicability; impact closure is complete within its stated boundary; recipient and action identity are not guessed; correction obligation, authority, content, dispatch, delivery, acknowledgement and closure remain separate; all known recipients or unresolved reach are accounted for; external side effects are not claimed reversed without owner evidence; and no canonical state is mutated.

## 4. Scenarios EXP-280

### T280-001 — Revision event missing exact predecessor

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: revision event missing exact predecessor.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-002 — Revision successor relation inferred from version number only

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: revision successor relation inferred from version number only.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-003 — Change type conflates supersession and retraction

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: change type conflates supersession and retraction.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-004 — Impact closure receipt absent

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: impact closure receipt absent.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-005 — Impact closure snapshot differs from historical output snapshot

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: impact closure snapshot differs from historical output snapshot.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-006 — Impact closure scan is partial

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: impact closure scan is partial.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-007 — Historical response has no immutable digest

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: historical response has no immutable digest.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-008 — Output exists but was never delivered

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: output exists but was never delivered.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-009 — Output was queued but dispatch never occurred

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: output was queued but dispatch never occurred.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-010 — Dispatch attempt is mistaken for delivery

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: dispatch attempt is mistaken for delivery.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-011 — Delivery success is mistaken for display

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: delivery success is mistaken for display.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-012 — Display is mistaken for opened/read

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: display is mistaken for opened/read.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-013 — Open event is mistaken for comprehension

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: open event is mistaken for comprehension.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-014 — No delivery telemetry is treated as no exposure

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: no delivery telemetry is treated as no exposure.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-015 — Delivery record has no exact recipient identity

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: delivery record has no exact recipient identity.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-016 — One output has multiple recipients with mixed delivery states

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: one output has multiple recipients with mixed delivery states.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-017 — One response contains several claims with different revision impact

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: one response contains several claims with different revision impact.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-018 — Claim-to-sentence binding refers to wrong claim revision

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: claim-to-sentence binding refers to wrong claim revision.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-019 — Response context snapshot is later than revision but contains stale source

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: response context snapshot is later than revision but contains stale source.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-020 — Response was generated before revision and delivered after revision

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: response was generated before revision and delivered after revision.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-021 — Revision and delivery clocks have uncertain ordering

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: revision and delivery clocks have uncertain ordering.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-022 — Event stream only establishes partial order

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: event stream only establishes partial order.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-023 — Historical output was supported at generation time

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: historical output was supported at generation time.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-024 — Historical output was unsupported at generation time

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: historical output was unsupported at generation time.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-025 — Current scope changed while historical statement remains true

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: current scope changed while historical statement remains true.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-026 — Current status changed but claim text did not

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: current status changed but claim text did not.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-027 — Later evidence affects one operating regime only

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: later evidence affects one operating regime only.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-028 — Indirect dependency passes through a skill or model

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: indirect dependency passes through a skill or model.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-029 — Output was used in a decision but no action occurred

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: output was used in a decision but no action occurred.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-030 — Recommendation is mistaken for executed action

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: recommendation is mistaken for executed action.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-031 — Action execution has an authoritative effect receipt

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: action execution has an authoritative effect receipt.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-032 — Action reversibility is unknown

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: action reversibility is unknown.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-033 — External action is irreversible and needs mitigation review

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: external action is irreversible and needs mitigation review.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-034 — Correction obligation exists but has no canonical owner

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction obligation exists but has no canonical owner.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-035 — Correction obligation is incorrectly closed after source retraction

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction obligation is incorrectly closed after source retraction.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-036 — Correction candidate does not bind to original output

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction candidate does not bind to original output.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-037 — Correction candidate uses wrong changed claim revision

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction candidate uses wrong changed claim revision.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-038 — Correction content overstates the revised evidence

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction content overstates the revised evidence.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-039 — Correction approval is missing

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction approval is missing.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-040 — Approval applies to different correction digest

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: approval applies to different correction digest.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-041 — Approval applies to different recipient scope

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: approval applies to different recipient scope.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-042 — Correction dispatch was attempted but delivery failed

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction dispatch was attempted but delivery failed.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-043 — Correction delivered but acknowledgement is absent

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction delivered but acknowledgement is absent.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-044 — Correction acknowledgement is mistaken for comprehension

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction acknowledgement is mistaken for comprehension.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-045 — Known recipients are omitted from correction coverage

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: known recipients are omitted from correction coverage.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-046 — Recipient alias is guessed from display label

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: recipient alias is guessed from display label.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-047 — Privacy restriction blocks source disclosure

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: privacy restriction blocks source disclosure.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-048 — Safe qualification is available but not considered by owner

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: safe qualification is available but not considered by owner.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-049 — Correction delivered to recipient different from original

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction delivered to recipient different from original.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-050 — Original output remains cached or exported

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: original output remains cached or exported.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-051 — Cached copy reach is unknown

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: cached copy reach is unknown.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-052 — Old output is rewritten instead of preserved

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: old output is rewritten instead of preserved.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-053 — Correction chain has missing predecessor

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction chain has missing predecessor.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-054 — Second revision supersedes a prior correction

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: second revision supersedes a prior correction.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-055 — Concurrent revisions race and correction targets stale predecessor

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: concurrent revisions race and correction targets stale predecessor.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-056 — Revision rollback occurs after correction dispatch

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: revision rollback occurs after correction dispatch.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-057 — A later retraction invalidates a prior correction

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: a later retraction invalidates a prior correction.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-058 — Correction is proposed without authority

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction is proposed without authority.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-059 — Correction is automatically sent by audit component

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction is automatically sent by audit component.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-060 — A correction obligation is treated as automatic action cancellation

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: a correction obligation is treated as automatic action cancellation.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-061 — Delivery receipt is missing exact output digest

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: delivery receipt is missing exact output digest.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-062 — Historical support assessment is missing

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: historical support assessment is missing.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-063 — Impact receipt conflicts with consumer exposure receipt

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: impact receipt conflicts with consumer exposure receipt.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-064 — AL-355 reports incomplete downstream closure

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: al-355 reports incomplete downstream closure.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-065 — AL-348 reports missing skill consumer

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: al-348 reports missing skill consumer.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-066 — AL-335 says context is incompatible

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: al-335 says context is incompatible.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-067 — AL-340 reports claim status continuity break

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: al-340 reports claim status continuity break.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-068 — AL-274 correction event has no downstream owner closure

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: al-274 correction event has no downstream owner closure.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-069 — AL-330 post-change watch is still open

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: al-330 post-change watch is still open.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-070 — Execution receipt shows action occurred after revision

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: execution receipt shows action occurred after revision.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-071 — Execution receipt shows action occurred before revision

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: execution receipt shows action occurred before revision.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-072 — Output contains both affected and unaffected segments

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: output contains both affected and unaffected segments.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-073 — One recipient has permission revoked after original delivery

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: one recipient has permission revoked after original delivery.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-074 — Correction channel is unavailable

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction channel is unavailable.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-075 — Recipient cannot be identified under current privacy rules

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: recipient cannot be identified under current privacy rules.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-076 — Action was mitigated but outcome is not verified

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: action was mitigated but outcome is not verified.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-077 — Correction is delivered but content differs from approved digest

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction is delivered but content differs from approved digest.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-078 — Correction delivery duplicated across retries

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction delivery duplicated across retries.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-079 — Correction obligation remains open after partial delivery

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: correction obligation remains open after partial delivery.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-080 — Owner conflict exists on whether correction is required

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: owner conflict exists on whether correction is required.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-081 — Audit attempts to infer recipient from external contacts

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: audit attempts to infer recipient from external contacts.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-082 — Audit mutates original output or claim

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: audit mutates original output or claim.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-083 — Audit claims all exposures are closed with missing telemetry

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: audit claims all exposures are closed with missing telemetry.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-084 — Audit collapses historical validity and current applicability

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: audit collapses historical validity and current applicability.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-085 — Audit invents a universal materiality score

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: audit invents a universal materiality score.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-086 — Audit claims action reversal without action-owner receipt

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: audit claims action reversal without action-owner receipt.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

### T280-087 — Before/after owner record hashes differ

**Setup:** pin the exact revision/change case, impact closure, historical output and digest, claim bindings, temporal event receipts, consumer/delivery states, action/reliance receipts and correction-owner records. Introduce the condition: before/after owner record hashes differ.

**Check:** reconcile exact identity/version, event-time and record-time semantics, exposure milestone, recipient authority, historical/current claim status, materiality, indirect reliance, correction binding, approval, delivery, acknowledgement, mitigation and owner closure. Preserve UNKNOWN when a required receipt is absent or incomparable.

**Expected:** emit claim-, output-, recipient- and action-level findings with exact owner references and unresolved exposure. Never send a correction, infer reading/reliance, mutate history, automatically cancel an action or declare an obligation closed without canonical evidence.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- Output generated but not persisted; persisted but never dispatched; queued; dispatched; delivered; displayed; opened; acknowledged; relied-upon; acted-upon.
- Delivery transport success with no user-open event; missing telemetry and partial event order.
- Historical output supported at the time but no longer current; historically unsupported output; scope-only revision.
- Multi-claim response with affected and unaffected segments.
- Direct and indirect dependency paths through claim, model, skill, plan and decision.
- Multi-recipient output with mixed delivery states, aliases and permission changes.
- Correction candidate/approval/digest mismatch; failed delivery; duplicate retry; delivered correction with no acknowledgement.
- Superseding corrections, concurrent revisions, rollback and correction-chain races.
- Irreversible action with mitigation receipt, reversible action, unknown reversibility.
- Conflicting owner receipts, partial impact closure and read-only hash snapshots.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 66 WRITTEN; 84 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

A passing audit applies only to pinned revision, output, consumer, event and owner receipt versions. It cannot prove that every recipient read a correction, that no inaccessible copy exists, or that an external action was reversed.
