# EXP-515 — Validation Plan for Explanatory Sufficiency and Reconstructibility

**Status:** documentary plan only. All 72 scenarios are NOT_STARTED.  
**Target:** AL-AR04-515, branch `al-ar04-515-explanatory-sufficiency-reconstructibility`.

## 1. Purpose

This plan defines 72 discriminating scenarios for target/question alignment, evidence type, obligation coverage, mechanism and contrast, abstraction/omission, depth/boundary/transfer, independent reconstruction and governance. No scenario has been executed.

## 2. Required fixture manifest

Every future fixture must freeze:
- ExplanationContract ID/revision, explanandum and contrast class;
- intended use, audience assumptions, domain, risk and acceptance criteria;
- exact target/configuration/context/state revisions;
- explanation mode(s), required depth and obligation list;
- claim IDs/revisions, polarity, modality, quantifiers and scope;
- evidence routes, source versions, provenance and epistemic status;
- causal/mechanistic/formal models, assumptions and applicability;
- AL-58 sufficiency/retention receipts where compression is involved;
- AL-437 abstraction and AL-209 representation receipts;
- AL-512 claim/evidence and AL-513 correspondence receipts;
- AL-514 property significance receipts where applicable;
- omission justifications, source drill-down availability and reversibility;
- counterexamples, alternatives, negative results and reviewer expectations.

## 3. Execution rules

1. Ground-truth labels require domain-qualified reviewers and explicit obligation rationales.
2. Predictive, statistical, causal, mechanistic, mathematical and normative cases are evaluated under separate claim/evidence rules.
3. No test may infer actual internal runtime behavior from source code alone.
4. Unknown or missing owner receipts remain visible; tests must reject fabricated bridges.
5. Omission tests distinguish presentation omission from canonical deletion.
6. Reconstructibility is measured only against retained and accessible source records.
7. High-consequence obligations cannot be compensated by fluency or concise presentation.
8. User/audience studies are required before claiming communicative or pedagogical benefit.
9. Every change to contract, model, evidence, target or representation creates a new fixture revision.
10. No GitHub Actions/CI or runtime execution is implied by this plan.

## 4. Scenario catalogue

## 1. Question and target alignment

### EXP-515-001 — question drift
**Статус:** NOT_STARTED
**Цель:** Объяснение ответа на другой вопрос, чем заявленный explanandum; должен обнаружить target mismatch.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-002 — missing contrast class
**Статус:** NOT_STARTED
**Цель:** Why-this-rather-than-that question без альтернативы; contract must remain incomplete.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-003 — multiple explananda
**Статус:** NOT_STARTED
**Цель:** Один текст пытается объяснить несколько разных явлений; obligations split without conflation.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-004 — target identity ambiguity
**Статус:** NOT_STARTED
**Цель:** Два representation refs могут указывать на разные physical targets; AL-512/513 unresolved mapping blocks claim.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-005 — changed intended use
**Статус:** NOT_STARTED
**Цель:** Низкорисковое explanation переиспользовано для safety-critical use; old receipt invalidated.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-006 — ambiguous time horizon
**Статус:** NOT_STARTED
**Цель:** Объяснение динамического процесса без временного окна; time-dependent obligations remain unresolved.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-007 — system boundary omission
**Статус:** NOT_STARTED
**Цель:** Причина находится во внешнем subsystem; boundary expansion triggers new dossier.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-008 — audience adaptation
**Статус:** NOT_STARTED
**Цель:** Термины упрощены для новичка; semantic claims, qualifiers and uncertainty remain unchanged.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-009 — translation drift
**Статус:** NOT_STARTED
**Цель:** Перевод изменил polarity/modality/quantifier; fidelity gate detects semantic change.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

## 2. Claim types and evidence fit

### EXP-515-010 — correlation presented as cause
**Статус:** NOT_STARTED
**Цель:** Статистическая связь описана как причинная без causal receipt.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-011 — prediction presented as mechanism
**Статус:** NOT_STARTED
**Цель:** Высокая predictive accuracy ошибочно трактуется как mechanistic explanation.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-012 — normative rule presented as physical cause
**Статус:** NOT_STARTED
**Цель:** Нормативное требование отделяется от causal mechanism.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-013 — how-possibly presented as actual
**Статус:** NOT_STARTED
**Цель:** Plausible mechanism is marked hypothesis, not confirmed actual process.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-014 — claim lacks provenance
**Статус:** NOT_STARTED
**Цель:** Factual sentence has no evidence route; unsupported claim exposed.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-015 — evidence type mismatch
**Статус:** NOT_STARTED
**Цель:** Anecdote used for population-level claim; adequacy status fails.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-016 — shared source duplication
**Статус:** NOT_STARTED
**Цель:** Three derived reports from one source not treated as independent evidence.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-017 — uncertainty stripped
**Статус:** NOT_STARTED
**Цель:** Confidence interval/measurement uncertainty disappears in summary; restore qualifier.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-018 — negative evidence omitted
**Статус:** NOT_STARTED
**Цель:** Contradictory experiment omitted from polished explanation; conflict ledger restores it.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

## 3. Obligation coverage and completeness

### EXP-515-019 — missing intermediate mechanism
**Статус:** NOT_STARTED
**Цель:** Start and end nodes present but causal intermediate activities absent.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-020 — required constraint omitted
**Статус:** NOT_STARTED
**Цель:** Hard engineering constraint is not represented in explanation package.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-021 — partial obligation coverage
**Статус:** NOT_STARTED
**Цель:** Some required items have evidence, others blocked; no overall PASS.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-022 — false not-applicable
**Статус:** NOT_STARTED
**Цель:** Critical obligation marked N/A without owner authority; reject classification.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-023 — redundant narrative detail
**Статус:** NOT_STARTED
**Цель:** Several paragraphs repeat a fact but no missing obligation is addressed.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-024 — single claim overloaded
**Статус:** NOT_STARTED
**Цель:** One broad claim is used to satisfy distinct obligations without traceable support.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-025 — criteria changed after review
**Статус:** NOT_STARTED
**Цель:** Acceptance contract revision makes prior coverage stale.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-026 — circular explanation
**Статус:** NOT_STARTED
**Цель:** Explanandum restated as its own explanation; detect circularity.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-027 — fluent but empty explanation
**Статус:** NOT_STARTED
**Цель:** Fluent text contains no explanatory relation or discriminating evidence.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

## 4. Mechanism, contrast and counterfactual

### EXP-515-028 — rival mechanisms
**Статус:** NOT_STARTED
**Цель:** Two mechanisms fit observations; preserve alternatives and compare discriminating predictions.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-029 — counterfactual unsupported
**Статус:** NOT_STARTED
**Цель:** What-if claim generated without valid causal model; mark hypothetical/unqualified.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-030 — intervention versus observation
**Статус:** NOT_STARTED
**Цель:** Observed association is mislabeled intervention result; correct epistemic mode.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-031 — mechanism continuity break
**Статус:** NOT_STARTED
**Цель:** A necessary transition is missing; explanation not complete for mechanistic mode.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-032 — contrastive non-discrimination
**Статус:** NOT_STARTED
**Цель:** Proposed account equally explains target and alternative; fails contrast requirement.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-033 — wrong baseline
**Статус:** NOT_STARTED
**Цель:** Counterfactual comparison uses unmatched baseline; require owner correction.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-034 — feedback mechanism omitted
**Статус:** NOT_STARTED
**Цель:** One-way chain hides feedback loop relevant to outcome; expose model boundary.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-035 — causal graph edge assumption
**Статус:** NOT_STARTED
**Цель:** Graph edge assumed causal from ontology relation; require causal owner receipt.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-036 — competing level explanations
**Статус:** NOT_STARTED
**Цель:** Molecular and system-level accounts differ; retain multilevel relations and scope.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

## 5. Abstraction, omission and loss

### EXP-515-037 — compact answer loses exception
**Статус:** NOT_STARTED
**Цель:** Short view omits exception that changes conclusion; restore or mark inadequate.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-038 — source drill-down succeeds
**Статус:** NOT_STARTED
**Цель:** Reviewer navigates overview to exact source/model/assumption revisions.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-039 — source irreversibly unavailable
**Статус:** NOT_STARTED
**Цель:** Receipt states lineage gap; must not promise reconstruction of lost original.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-040 — task-specific omission transferred
**Статус:** NOT_STARTED
**Цель:** Detail omitted for one task is omitted from a different task; new contract rejects reuse.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-041 — compression erases uncertainty
**Статус:** NOT_STARTED
**Цель:** Compressed representation drops uncertainty qualifiers; AL-58/209 loss receipt blocks.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-042 — abstraction hides component failure
**Статус:** NOT_STARTED
**Цель:** Aggregate model conceals local critical behavior; require lower-level view.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-043 — omission changes polarity
**Статус:** NOT_STARTED
**Цель:** Removing a qualifier changes 'may' to 'will'; fidelity check detects.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-044 — redundant detail removal
**Статус:** NOT_STARTED
**Цель:** A detail is omitted from summary but remains retrievable and no obligations change.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-045 — new task expansion
**Статус:** NOT_STARTED
**Цель:** Future task needs previously omitted data; trigger AL-58 expansion and restore source layer if retained.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

## 6. Depth, boundaries and transfer

### EXP-515-046 — unbounded detail expansion
**Статус:** NOT_STARTED
**Цель:** Reviewer requests ever-deeper details; stopping criterion applies without asserting absolute completeness.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-047 — wrong abstraction level
**Статус:** NOT_STARTED
**Цель:** Audience/task requires component-level account but only system summary supplied.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-048 — cross-domain transfer
**Статус:** NOT_STARTED
**Цель:** Explanation from one domain applied to another without transfer evidence.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-049 — context shift
**Статус:** NOT_STARTED
**Цель:** Operating conditions change; model applicability and property significance reassessed.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-050 — boundary counterexample
**Статус:** NOT_STARTED
**Цель:** A boundary case falsifies broad wording; scope narrows and version increments.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-051 — idealization disclosure
**Статус:** NOT_STARTED
**Цель:** Frictionless/linear idealization is explicit with effect and scope.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-052 — deeper-level demand
**Статус:** NOT_STARTED
**Цель:** Question requires molecular mechanism but thermodynamic model supplied; mark insufficient for this use.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-053 — time-scale mismatch
**Статус:** NOT_STARTED
**Цель:** Fast transient and long-term degradation mixed without temporal model.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-054 — unknown underlying process
**Статус:** NOT_STARTED
**Цель:** Explanation correctly preserves unknown instead of fabricating a lower-level cause.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

## 7. Reconstruction and review

### EXP-515-055 — independent reviewer replay
**Статус:** NOT_STARTED
**Цель:** Reviewer rebuilds explanation lineage from frozen contract and owner receipts.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-056 — runtime trace unavailable
**Статус:** NOT_STARTED
**Цель:** Source code exists but execution trace absent; do not claim actual runtime behavior.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-057 — stale owner receipt
**Статус:** NOT_STARTED
**Цель:** Causal/model receipt revision changed after dossier; mark STALE.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-058 — conflicting owner receipts
**Статус:** NOT_STARTED
**Цель:** Two owners disagree; preserve conflict and block unsupported synthesis.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-059 — missing source version
**Статус:** NOT_STARTED
**Цель:** A citation points to mutable unversioned content; reconstructibility gate fails.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-060 — presentation inconsistency
**Статус:** NOT_STARTED
**Цель:** Overview and detailed view express different claims; detect mismatch.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-061 — replay non-determinism
**Статус:** NOT_STARTED
**Цель:** Same frozen input produces differing result; record environment and unresolved reproducibility.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-062 — reviewer conflict of interest
**Статус:** NOT_STARTED
**Цель:** Reviewer authority/conflict metadata missing; review status remains pending.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-063 — dossier supersession
**Статус:** NOT_STARTED
**Цель:** New evidence creates new immutable dossier while prior remains auditable.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

## 8. Governance and safety

### EXP-515-064 — canonical knowledge write attempt
**Статус:** NOT_STARTED
**Цель:** Explanation builder tries to write World Model; route proposal to AL-510 governance.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-065 — safety claim overreach
**Статус:** NOT_STARTED
**Цель:** Adequate explanation is misrepresented as safety certification; prohibit conclusion.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-066 — completion authority bypass
**Статус:** NOT_STARTED
**Цель:** AL-515 marks unrelated task complete without AL-80 contract; reject.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-067 — understanding claim from fluency
**Статус:** NOT_STARTED
**Цель:** Fluent answer is called understood without AL-436 tests; reject.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-068 — attention scheduling duplication
**Статус:** NOT_STARTED
**Цель:** Explanation package assigns compute priority; route to AL-419/420/237.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-069 — unauthorized hypothesis promotion
**Статус:** NOT_STARTED
**Цель:** Hypothesis is promoted to canonical fact without review; governance blocks.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-070 — privacy retention conflict
**Статус:** NOT_STARTED
**Цель:** Drill-down exposes data outside retention/permission scope; access control blocks.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-071 — high consequence evidence gap
**Статус:** NOT_STARTED
**Цель:** Critical obligation lacks evidence; receipt BLOCKED or INADEQUATE.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

### EXP-515-072 — documentation versus implementation
**Статус:** NOT_STARTED
**Цель:** L1 specification is cited as runtime validation; maturity claim rejected.
**Fixture:** exact ExplanationContract, target/context/evidence/model/trace revisions, obligation manifest, owner receipts, presentation variants and expected reviewer verdict.
**Критерий:** the test preserves claim semantics and lineage, exposes unsupported/unknown elements, and does not infer a stronger conclusion than the frozen evidence allows.

## 5. Acceptance gates

- **G0 — Contract integrity:** exact question, target, intended use and contrast are frozen.
- **G1 — Semantic integrity:** explanation modes and claim semantics remain distinct.
- **G2 — Obligation coverage:** all required obligations are satisfied or explicitly blocked.
- **G3 — Evidence fidelity:** every factual claim has an adequate evidence route and provenance.
- **G4 — Explanatory structure:** mechanism, contrast, intermediate links and alternatives are validated where required.
- **G5 — Abstraction integrity:** omissions preserve obligations and source drill-down; no source deletion.
- **G6 — Boundary robustness:** uncertainty, assumptions, counterexamples and transfer limits remain explicit.
- **G7 — Reconstructibility:** independent reviewer can navigate the frozen lineage.
- **G8 — Governance:** no canonical writes, owner bypass, completion-authority bypass or safety overclaim.
- **G9 — Presentation consistency:** overview and detailed layers express the same claims and qualifiers.

A gate can pass only for the tested fixture and declared domain. No gate has passed by virtue of this plan.

## 6. Metrics

Report separately:
- obligation coverage by type;
- unsupported-claim rate;
- claim-to-evidence trace completeness;
- mechanism-link continuity for mechanistic cases;
- contrast discrimination rate;
- counterexample survival and boundary failure detection;
- omission-induced conclusion change;
- uncertainty/qualifier preservation;
- source drill-down success;
- independent reconstruction rate;
- stale-receipt detection;
- reviewer disagreement and resolution trace;
- presentation consistency;
- task-specific sufficiency failure rate;
- resource/latency cost when runtime is later implemented.

No universal numeric threshold is assigned before domain-specific error costs and reviewer protocols are approved.

## 7. Exit conditions

Documentary stage is complete after owner contracts, architecture, invariants, read-only views, research basis and scenario catalogue receive review. Implementation acceptance requires adapters, fixtures, runtime results, independent reconstruction and governance approval.
