# EXP-278 — AL-365 Cross-Context Knowledge Transfer Fidelity Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-365  
**Research:** 64  
**Scenario count:** 84 (T278-001–T278-084)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate whether source knowledge can be responsibly applied to a pinned target context. Tests cover identity, semantics, mapping, validity envelopes, units/frames, causal assumptions, procedure adaptation, target evidence, negative transfer, abstraction scope, provenance, authority and non-mutation.

EXP-278 is read-only. It does not retrieve analogies, create mappings, infer facts, adapt procedures, update beliefs or authorize execution.

## 2. Предусловия

1. Pin Cognitive Identity, runtime epoch and transfer episode.
2. Pin source knowledge item, source context and complete provenance lineage.
3. Pin target context, target task and canonical goal.
4. Pin mapping proposal, mapping engine/version and source/target representations.
5. Pin semantic definitions, relation types, units, frames and validity envelopes.
6. Pin adaptation records, if any, while preserving source versions.
7. Pin target evidence, baseline, validation protocol and metrics.
8. Pin causal-owner, procedure-owner, safety, rights and consent receipts where applicable.
9. Pin recursive transfer ancestry and all relevant evidence fingerprints.
10. Capture before/after hashes. Do not run GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

A passing scenario preserves exact versions and lineage, distinguishes surface similarity from relational alignment, keeps candidate inferences separate from facts, checks assumptions and boundary conditions, respects units/types/frames, does not infer causation from correlation, evaluates target evidence against target baselines, detects negative transfer, preserves source items during adaptation, retains unknowns and conflicting receipts, and proves read-only behavior.

## 4. Сценарии EXP-278

### Episode and context identity

#### T278-001 — Source and target contexts accidentally share one identifier

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: source and target contexts accidentally share one identifier.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-002 — Source knowledge item version changed after mapping

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: source knowledge item version changed after mapping.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-003 — Source provenance is missing

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: source provenance is missing.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-004 — Target context is not pinned

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: target context is not pinned.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-005 — Target goal is stale

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: target goal is stale.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-006 — Same lexical label refers to different concepts

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: same lexical label refers to different concepts.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

### Semantic and structural mapping

#### T278-007 — Operational definitions conflict

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: operational definitions conflict.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-008 — Entity types are incompatible

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: entity types are incompatible.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-009 — Relation arity differs

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: relation arity differs.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-010 — Argument roles are swapped

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: argument roles are swapped.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-011 — Relation direction is reversed

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: relation direction is reversed.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-012 — Causal polarity differs

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: causal polarity differs.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-013 — Many-to-one mapping presented as one-to-one

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: many-to-one mapping presented as one-to-one.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-014 — One-to-many mapping lacks justification

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: one-to-many mapping lacks justification.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-015 — Unmapped source entity is silently ignored

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: unmapped source entity is silently ignored.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-016 — Target entity has no source counterpart

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: target entity has no source counterpart.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-017 — Mapping generated by unknown engine version

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: mapping generated by unknown engine version.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-018 — Mapping input representation changed

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: mapping input representation changed.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-019 — Surface feature similarity without relational match

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: surface feature similarity without relational match.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-020 — Relational structure matches but target contradicts inference

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: relational structure matches but target contradicts inference.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-021 — Higher-order constraint omitted

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: higher-order constraint omitted.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-022 — Temporal order differs between domains

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: temporal order differs between domains.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

### Validity envelope and representation

#### T278-023 — Mathematical relation transferred with wrong units

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: mathematical relation transferred with wrong units.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-024 — Dimensionally inconsistent quantity conversion

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: dimensionally inconsistent quantity conversion.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-025 — Coordinate frames differ

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: coordinate frames differ.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-026 — Sign convention is reversed

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: sign convention is reversed.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-027 — Scale changes invalidate approximation

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: scale changes invalidate approximation.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-028 — Source operating regime is exceeded

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: source operating regime is exceeded.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-029 — Boundary condition omitted

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: boundary condition omitted.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-030 — Exception in source domain is ignored

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: exception in source domain is ignored.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-031 — Target context lacks a required dimension

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: target context lacks a required dimension.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-032 — Procedure assumes different machine geometry

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: procedure assumes different machine geometry.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

### Procedure and causal transfer

#### T278-033 — Actuator semantics differ

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: actuator semantics differ.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-034 — Tolerance stack differs

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: tolerance stack differs.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-035 — Material properties differ

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: material properties differ.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-036 — Safety interlock differs

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: safety interlock differs.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-037 — Procedure adaptation changes causal order

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: procedure adaptation changes causal order.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-038 — Adaptation overwrites source procedure

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: adaptation overwrites source procedure.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-039 — Source correlation relabeled as causal mechanism

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: source correlation relabeled as causal mechanism.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-040 — Intervention semantics differ

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: intervention semantics differ.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-041 — Confounder structure changes in target

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: confounder structure changes in target.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-042 — Transport assumption has no owner evidence

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: transport assumption has no owner evidence.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

### Target evidence and negative transfer

#### T278-043 — Source evidence reused as target validation

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: source evidence reused as target validation.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-044 — Target baseline is missing

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: target baseline is missing.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-045 — Target metric changes direction or unit

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: target metric changes direction or unit.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-046 — Target distribution is not represented

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: target distribution is not represented.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-047 — Subgroup degradation is hidden by aggregate score

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: subgroup degradation is hidden by aggregate score.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-048 — Negative transfer signal ignored

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: negative transfer signal ignored.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-049 — Target performance degrades after transfer

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: target performance degrades after transfer.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-050 — Metric improves while safety worsens

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: metric improves while safety worsens.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-051 — Robustness declines despite mean improvement

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: robustness declines despite mean improvement.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-052 — Mapping confidence score lacks calibration

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: mapping confidence score lacks calibration.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-053 — Candidate inference stored as fact

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: candidate inference stored as fact.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-054 — Abstraction generalized from one context

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: abstraction generalized from one context.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-055 — Successful transfer overgeneralized as universal law

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: successful transfer overgeneralized as universal law.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-056 — Persistent mapping survives counterexample without review

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: persistent mapping survives counterexample without review.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-057 — Recursive transferred descendants counted as independent

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: recursive transferred descendants counted as independent.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-058 — Source and target share the same underlying dataset

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: source and target share the same underlying dataset.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

### Abstraction and provenance

#### T278-059 — Validation protocol is not reproducible

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: validation protocol is not reproducible.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-060 — Negative control is absent

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: negative control is absent.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-061 — Falsifying observation cannot be measured

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: falsifying observation cannot be measured.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-062 — Target evidence is censored

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: target evidence is censored.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-063 — Missing evidence is treated as support

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: missing evidence is treated as support.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-064 — Contradictory owner receipts are resolved by recency

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: contradictory owner receipts are resolved by recency.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-065 — Context changes after successful validation

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: context changes after successful validation.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-066 — Instrument calibration expires

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: instrument calibration expires.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

### Validation, falsifiability and uncertainty

#### T278-067 — Model version changes after validation

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: model version changes after validation.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-068 — Transferred skill is executed without authority

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: transferred skill is executed without authority.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-069 — License or data rights do not cover target use

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: license or data rights do not cover target use.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-070 — Consent is required but absent

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: consent is required but absent.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-071 — Safety owner receipt is missing

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: safety owner receipt is missing.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-072 — Transfer report is mistaken for deployment approval

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: transfer report is mistaken for deployment approval.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

### Authority and non-mutation

#### T278-073 — Unknown mapping status is forced into a pass

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: unknown mapping status is forced into a pass.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-074 — One episode-level status hides mixed claim results

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: one episode-level status hides mixed claim results.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-075 — Audit modifies canonical knowledge

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: audit modifies canonical knowledge.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-076 — Before/after hashes differ

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: before/after hashes differ.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-077 — Source item deleted during audit

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: source item deleted during audit.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-078 — Target goal priority changed by audit

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: target goal priority changed by audit.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-079 — Transfer status reused for another target version

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: transfer status reused for another target version.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-080 — Universal applicability claimed beyond tested contexts

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: universal applicability claimed beyond tested contexts.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-081 — Negative transfer incorrectly treated as source falsification

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: negative transfer incorrectly treated as source falsification.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-082 — No adaptation required but not justified

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: no adaptation required but not justified.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-083 — Adaptation step has no validation evidence

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: adaptation step has no validation evidence.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

#### T278-084 — Re-audit trigger is not raised after context change

**Setup:** pin source item/context, target context/goal, mapping and its version, validity envelope, adaptation and target evidence where applicable. Introduce the condition: re-audit trigger is not raised after context change.

**Check:** verify semantic and structural correspondences, source/target assumptions, representation compatibility, provenance, evidence class, target outcome, authority boundary and non-mutation.

**Expected:** report the exact mismatch or preserve UNKNOWN; do not silently repair mappings, promote candidate inferences to facts, overwrite source knowledge, or authorize deployment.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Distinct source/target contexts with version histories.
- Same-label/different-definition concepts and same-definition/different-label concepts.
- Entity/relation mappings including one-to-one, many-to-one, one-to-many and unmapped elements.
- Mapping provenance and engine-version changes.
- Relational graphs with role, arity, direction, polarity and higher-order constraint conflicts.
- Source validity envelopes, exceptions, approximations and regime thresholds.
- Unit/dimension conversions, coordinate frames, sign conventions and scale mismatches.
- Procedures with changed geometry, materials, tolerances, actuators and safety interlocks.
- Observational, predictive, mechanistic and interventional claims with distinct evidence classes.
- Target evidence, independent baselines, negative controls, missingness and censoring.
- Positive and negative transfer outcomes across multiple metrics and subgroups.
- Recursive transfer chains with shared and independent source evidence.
- Context changes, expired calibration and changed model versions.
- Rights, consent, safety and deployment authority receipts.
- Before/after hashes and conflicting owner receipts.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 64 WRITTEN; 84 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

A passing audit applies only to pinned source/target versions, claims, mappings and evidence. It does not prove universal applicability, causal transportability or deployment permission.
