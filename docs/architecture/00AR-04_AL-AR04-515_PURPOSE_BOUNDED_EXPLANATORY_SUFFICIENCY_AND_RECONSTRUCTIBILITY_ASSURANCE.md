# AL-AR04-515 — Purpose-Bounded Explanatory Sufficiency and Reconstructibility Assurance

**Identifier:** AL-AR04-515  
**Title:** Purpose-Bounded Explanatory Sufficiency and Reconstructibility Assurance  
**Version:** 1.0  
**Date:** 2026-12-23  
**Maturity:** L1 — research-informed integration contract; implementation and empirical validation are not claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Branch:** `al-ar04-515-explanatory-sufficiency-reconstructibility`  
**Dependency base:** AL-AR04-514 contextual property significance branch.  
**Primary owners consumed:** AL-58, AL-80, AL-144, AL-209, AL-437, AL-436, AL-477, AL-512, AL-513, AL-514; AL-435, AL-041 and authorized causal/domain owners.

## 1. Purpose

AL-515 defines a governed integration contract for producing and checking an explanation that is **sufficient for one explicitly declared question and intended use, while remaining traceable to the full underlying evidence, models, assumptions, alternatives and unresolved gaps**.

The problem is not simply to make an answer shorter. It is to preserve the inferential structure that makes the explanation warranted:
- what exactly is being explained;
- which contrast or alternative is being addressed;
- what kind of explanation is requested;
- which entities, properties, activities, relations and conditions do explanatory work;
- how claims connect to mechanisms, models, premises and evidence;
- which details may be omitted for this use and why;
- what assumptions, uncertainty, counterexamples and scope limits remain;
- how a reader or independent reviewer can inspect the deeper source layers.

AL-515 produces an **Explanation Adequacy Dossier (EAD)** and a scoped **Explanation Adequacy Receipt (EAR)**. These are versioned, read-only integration products referencing canonical owner records. AL-515 is not a new explanation database, causal engine, abstraction engine, compression algorithm, understanding evaluator or completion authority.

## 2. Core thesis

**An explanation is sufficient only relative to a declared explanandum, question, contrast, audience/use, domain, evidence standard and acceptance contract.**

There is no universally minimal explanation. A short predictive answer may be sufficient for one low-risk operational query but inadequate for:
- causal attribution;
- mechanistic understanding;
- safety justification;
- scientific theory evaluation;
- engineering design verification;
- audit or dispute resolution;
- transfer to a new environment;
- reproducing a decision or experiment.

An explanation can be concise at its surface while preserving a navigable, non-destructive path to all details required for deeper inspection. The compact view is a presentation projection, not permission to erase knowledge.

## 3. Non-duplication and owner boundaries

| Existing owner | Canonical responsibility | AL-515 contract |
|---|---|---|
| AL-58 | Task-family sufficiency, minimal representations, task envelopes, retention tiers, sufficiency certificates | Consumes the exact TaskSufficiencyContract/TaskEnvelope; does not re-optimize representations or declare minimality |
| AL-80 | Completion contract, acceptance criteria, independent verification, completion status | Supplies explanation-specific evidence to completion owner; AL-515 does not declare arbitrary tasks complete |
| AL-436 | Meaning integration, IntegratedSituationModel, context, coherence and operational understanding tests | Owns integrated interpretation and understanding; AL-515 packages explanatory obligations and traces |
| AL-437 / AL-133 / AL-149 | Abstraction, hierarchical knowledge, invariants, generalization and transfer | Supply abstraction candidates and transfer assessments; AL-515 does not discover abstractions |
| AL-209 | Representation choice/switching, semantic preservation, transformation and round-trip | Supplies representation contract and loss/semantic preservation receipts |
| AL-144 / AL-130 | Internal computation/decision causal provenance, trace, replay and counterfactual audit | Supply actual execution lineage; AL-515 cannot invent or reconstruct unavailable runtime events |
| AL-477 | Scientific reasoning, explanatory models, theory comparison, mechanism and empirical evaluation | Supplies scientific explanation/model review; AL-515 does not create another scientific reasoning engine |
| AL-100 and domain causal owners | External causal models, mechanisms, counterfactuals and interventions | Supply causal claims and authorized intervention receipts |
| AL-512 | Claim–target–evidence correspondence | Qualifies each claim/evidence route; AL-515 does not reclassify evidence |
| AL-513 | Cross-representation identity, correspondence, invariants and loss | Qualifies target and representation correspondence |
| AL-514 | Context-dependent property significance | Supplies scoped property relevance and omission/consequence receipts |
| AL-435 | Epistemic status, uncertainty, provenance and competence | Supplies support, uncertainty and reviewer/owner competence |
| AL-041 | Scientific/engineering significance, model adequacy, applicability and transfer | Supplies model and domain adequacy receipts |
| AL-032 / decision owners | Decision policy, alternatives, utility and authorized choice | Supplies decision question and permitted use; AL-515 does not choose |

If any required owner receipt is unavailable, the dependent obligation remains UNKNOWN, UNAVAILABLE, BLOCKED or NOT_ASSESSED. The system must not silently create a substitute engine.

## 4. Critical distinctions

1. **Explanandum:** phenomenon, outcome, decision, behavior, claim or change to be explained.
2. **Explanans:** the propositions, model, evidence and relations offered as explanation.
3. **Explanation:** an answer to a specified explanatory question; not merely a description or list of correlated facts.
4. **Explanation package:** linked claims, model/trace, evidence, assumptions, limitations and presentation levels.
5. **Sufficiency:** adequate for the registered question and intended use under declared acceptance conditions.
6. **Completeness:** coverage of required explanatory obligations, not inclusion of every fact in the universe.
7. **Soundness/fidelity:** claims accurately represent their source model/evidence and preserve modality and uncertainty.
8. **Minimality:** no detail can be removed under the chosen formal criterion without violating a specified requirement; it is not equivalent to shortness.
9. **Abstraction:** change of representational level under AL-437/209; not deletion of source knowledge.
10. **Compression:** transformation of information under AL-58/AL-183; not proof that omitted information is universally irrelevant.
11. **Reconstructibility:** ability to navigate and reproduce the claim-to-source/model/assumption lineage from retained records; not reversal of irreversible transformations.
12. **Explanatory depth:** the level and organization of details needed to answer the target question; deeper is not automatically better.
13. **Causal explanation:** explanation invoking causal relations under authorized causal evidence and assumptions.
14. **Mechanistic explanation:** explanation of entities, activities, properties and organization that produce/maintain the phenomenon.
15. **Predictive explanation:** account that supports prediction; prediction alone does not establish a causal or mechanistic account.
16. **How-possibly explanation:** candidate organization that could produce the phenomenon; not confirmation of the actual mechanism.
17. **How-actually-enough explanation:** supported account of the actual mechanism at a level adequate for the declared use.
18. **Contrastive explanation:** explains why this outcome rather than a specified alternative.
19. **Normative explanation:** explains why an action/result is required or permitted under a stated rule; must not be confused with a factual causal claim.
20. **Explanatory stopping point:** satisfaction of scoped obligations and acceptance criteria; not proof that no deeper detail exists.

## 5. Explanation modes and obligation types

An EAD declares one or more modes:
- descriptive / structural;
- statistical / probabilistic;
- predictive;
- functional / teleological (with explicit function owner and no unsupported intention attribution);
- causal;
- mechanistic;
- mathematical / formal;
- computational / algorithmic;
- historical / temporal;
- contrastive;
- normative / rule-based;
- mixed, with separate claims and evidence requirements for each.

Typical obligations include target identity, contrast class, relevant conditions, entities and activities, organization, intermediate links, governing constraints, evidence, model assumptions, alternatives, counterexamples, uncertainty, temporal/spatial scope, consequences and limits.

Not every mode requires every obligation. The exact obligation set is derived from the explanatory contract and relevant domain standards. Missing obligations must be visible.

## 6. Contract structures

### 6.1 ExplanationContract (EC)
`contract_id; revision; task_contract_ref; explanandum_ref; question_type; question_text_or_formal_ref; contrast_class_ref; intended_use; audience_capability_profile_ref; domain_ref; target_ref; target_revision; context_snapshot_ref; time_horizon; system_boundary; explanation_modes[]; required_depth; evidence_standard_ref; risk_class; acceptance_criteria_ref; permitted_uses[]; prohibited_uses[]; validity_scope; owner_manifest; status.`

### 6.2 ExplanatoryObligation (EO)
`obligation_id; contract_ref; obligation_type; description; necessity_basis; source_standard_or_owner_ref; required_claim_refs[]; evidence_requirement; verification_method; criticality_owner_ref; status; unresolved_reason.`

### 6.3 ExplanationClaimNode (ECN)
`claim_node_id; claim_ref; claim_revision; claim_type; modality; polarity; quantifier; scope; epistemic_status_ref; evidence_route_ref; owner_ref; supports_or_qualifies_obligations[]; dependencies[]; contradictions[]; status.`

### 6.4 ExplanationDependencyProjection (EDP)
`projection_id; contract_ref; explanandum_ref; claim_nodes[]; typed_edges[]; premise_refs[]; mechanism_refs[]; model_refs[]; assumption_refs[]; evidence_refs[]; transformation_refs[]; owner_receipts[]; unresolved_edges[]; query_revision; read_only=true.`

This is a projection over owner-controlled structures. It is not a second canonical causal/knowledge graph.

### 6.5 OmissionJustificationRecord (OJR)
`omission_id; omitted_detail_ref; source_revision; affected_obligation_refs[]; reason; intended_use_scope; counterexample_checks[]; task_sufficiency_receipt_ref; property_significance_receipt_ref; abstraction_or_loss_receipt_ref; source_retrieval_route; reversibility_status; reviewer; status.`

An omission can be allowed for one view and prohibited for another. Omission never deletes canonical source information.

### 6.6 ExplanationAdequacyDossier (EAD)
`dossier_id; contract_ref; contract_revision; target_and_context_snapshot; evidence_cutoff; obligation_coverage_map; claim_dependency_projection_ref; explanation_levels[]; omissions[]; alternative_explanations[]; counterexamples[]; model_and_trace_receipts[]; uncertainty_and_conflict_manifest; scope_and_transfer_limits; unresolved_obligations[]; validation_results[]; reviewer_manifest; status; supersedes_dossier_ref.`

### 6.7 ExplanationAdequacyReceipt (EAR)
`receipt_id; dossier_ref; dossier_revision; intended_use; obligation_coverage_status; claim_fidelity_status; provenance_status; reconstructibility_status; explanatory_mode_statuses[]; limitations[]; prohibited_conclusions[]; owner_receipt_manifest; reviewer; valid_until; reopen_triggers[]; status.`

EAR is not a universal score. Each status dimension remains separate.

## 7. Explanation adequacy dimensions

Assess independently:
- target alignment: does it explain the declared explanandum?
- contrastive adequacy: does it discriminate the target from relevant alternatives?
- obligation coverage: are all required explanatory obligations addressed?
- claim soundness/fidelity: does every claim match its source and preserve qualifiers?
- evidence adequacy: is each claim supported by the required kind of evidence?
- mechanism continuity: are required intermediate steps and organization present?
- explanatory relevance: do included elements perform a role in answering the question?
- abstraction adequacy: is the chosen level appropriate, with source drill-down?
- scope correctness: are boundary conditions and transfer limits explicit?
- uncertainty integrity: are unknowns, conflicts and model assumptions preserved?
- counterexample robustness: are discriminating negative/boundary cases addressed?
- reconstructibility: can an independent reviewer navigate from claims to sources, models and assumptions?
- communicative adequacy: is the selected presentation usable for its declared audience without changing factual content?

No dimension may silently compensate for failure in another. A fluent and concise explanation can still be unsupported, incomplete, circular or out of scope.

## 8. Omission and stopping rules

An explanatory detail may be omitted from a particular presentation only if:
1. the ExplanationContract and intended use are fixed;
2. no required obligation depends on the detail;
3. no hard constraint, safety condition, normative requirement or critical boundary is hidden;
4. the omission does not change claim polarity, quantifier, modality, uncertainty or scope;
5. the omission does not collapse competing explanations or dissent;
6. relevant counterexample/ablation checks do not expose a violated obligation;
7. the source and omission rationale remain navigable under retention/governance policy;
8. the omission is reversible at the presentation layer or explicitly marked irreversible where it is not;
9. AL-58/AL-209/AL-513 owner receipts qualify any transformation or representation loss;
10. AL-514 receipt qualifies contextual property significance where a property is omitted.

The stopping rule is obligation-based: stop adding detail when required obligations are met and the registered acceptance conditions hold, while residual gaps and deeper available layers remain discoverable. This is not a metaphysical claim that no more complete explanation is possible.

## 9. Thirty procedures AL515.01–AL515.30

### AL515.01 — Freeze the explanandum and question
Получить от task/goal owners точный explanandum: какое явление, утверждение, решение, действие или изменение требуется объяснить. Зафиксировать форму why/how/what-if/how-possible/how-actually question, contrast class, time horizon and intended use. Не подменять вопрос общим 'объясни всё'.

### AL515.02 — Declare the explanation contract
Получить scope, audience/competence assumptions, domain, acceptable error, risk class, explanation timing, required evidence class and authorized use. Не создавать новую модель пользователя или ценностей.

### AL515.03 — Resolve the target and identity
Получить canonical target, entity/event/process/system references, configuration and revision from owners. Проверить AL-512/513 correspondence where multiple representations are involved.

### AL515.04 — Freeze evidence and model cutoff
Зафиксировать source/evidence/model/measurement/trace revisions and cutoff time. Все последующие ссылки должны указывать на точную версию.

### AL515.05 — Select explanation family without collapsing types
Определить требуемые виды: descriptive, statistical, functional, causal, mechanistic, mathematical, computational, historical, normative, contrastive or mixed. Допускаются несколько одновременно; нельзя выводить causal explanation из prediction-only evidence.

### AL515.06 — Declare explanation depth and level
Получить требуемый organizational/abstraction level: system, subsystem, component, process, algorithm, mathematical, physical or molecular. Указать почему более глубокий или более грубый уровень нужен/не нужен.

### AL515.07 — Obtain candidate explanatory structures
Запросить causal/mechanistic structures from AL-100/144/477 and domain owners; functional relations from AL-436/514; formal derivations from mathematical owners; history from temporal/episodic owners. Не строить параллельный graph.

### AL515.08 — Bind each claim to its evidence route
Для каждого explanatory claim получить AL-512 evidence correspondence, AL-435 epistemic status, provenance, source authority and validity. Не выводить истинность из связности или coherence.

### AL515.09 — Bind properties to contextual significance
Использовать AL-514 receipts для property-level significance under the exact task/context. Не повторять property relevance evaluation.

### AL515.10 — Bind abstractions to preserved detail
Получить AL-437 abstraction candidate, AL-209 representation contract and AL-513 loss/invariance receipts. Каждая abstraction должна сохранять source drill-down and exceptions.

### AL515.11 — Define explanatory obligations
Разложить question на обязательства: target identification, relevant conditions, entities/activities, organization, mechanism or relation, intermediate steps, boundary conditions, alternatives, uncertainty, evidence and consequences.

### AL515.12 — Construct claim-to-obligation coverage map
Связать каждый obligation с one or more claims, source records, owner receipts and tests. Uncovered obligation remains explicit; no fabricated bridge.

### AL515.13 — Identify indispensable dependencies
Определить элементы, удаление которых разрушает inference, mechanism, boundary, contrast or interpretation. Получить owner-qualified evidence; не использовать generic feature ranking.

### AL515.14 — Identify safely omissible detail
Кандидат на omission допускается только если omission is justified for this contract, no required obligation/constraint is lost, and source remains retrievable where governance permits. 'Not needed here' is not 'unimportant universally'.

### AL515.15 — Preserve unresolved and dissenting structures
Сохранить competing hypotheses, incompatible models, negative evidence, minority views, unobserved mechanisms and open assumptions. Не синтезировать ложный consensus.

### AL515.16 — Build explanation dependency graph
Сформировать read-only dependency projection: explanandum, claims, premises, mechanisms, assumptions, evidence, models, transformations and owner receipts. Edge types are typed and owner-supplied.

### AL515.17 — Test productive/constructive adequacy
Если объяснение заявляет механизм или модель, проверить через соответствующего owner, может ли формальная структура воспроизвести target pattern/outcome in scope. Не путать fit with truth or causal identification.

### AL515.18 — Test contrastive discrimination
Проверить, отвечает ли explanation на 'why this rather than that'; сравнить matched alternatives and relevant contrasts. Объяснение, одинаково совместимое со всеми вариантами, может не объяснять конкретный контраст.

### AL515.19 — Test counterfactual and intervention commitments
Запросить допустимые counterfactual/intervention checks from causal owners. Разделить observational, interventional and hypothetical statements; не выдавать мысленный сценарий за выполненный эксперимент.

### AL515.20 — Test mechanism continuity and intermediate links
Проверить промежуточные стадии, entities, activities, organization, timing and constraints. Разрыв в цепочке обозначить, а не заполнять правдоподобным текстом.

### AL515.21 — Test scope, boundary and transfer
Проверить range, population, context, temporal/spatial scale, assumptions and domain transfer. При выходе за область действия создать limitation, не расширять утверждение.

### AL515.22 — Test explanation fidelity and provenance
Сверить текстовую/графическую/формальную rendition с owner model and evidence; каждое утверждение должно сохранять polarity, modality, quantifier, uncertainty and provenance.

### AL515.23 — Test omission and abstraction sensitivity
Выполнить owner-authorized deletion/ablation or detail perturbations. Установить, какие conclusions cease to hold; сохранить negative results. Не считать perturbation причинной без валидного дизайна.

### AL515.24 — Test alternative explanations and circularity
Проверить rival hypotheses, alternative mechanisms, circular explanations, redescriptions, unexplained labels and hidden assumptions. Не выбирать победителя без критериев и evidence.

### AL515.25 — Determine scoped stopping condition
Остановить углубление только когда все required obligations покрыты или явно blocked, relevant counterexamples addressed, residual gaps declared and intended-use acceptance criteria met. Это не утверждение, что дальнейшие детали не существуют.

### AL515.26 — Generate multi-level explanation package
Сформировать linked overview, intermediate account and detailed drill-down. Каждый уровень ссылается на тот же immutable evidence and claim set; детали не теряются при переходе к краткому виду.

### AL515.27 — Verify reconstructibility and replay
Независимый reviewer должен восстановить claim/evidence/model/assumption path from references and versions. Это lineage reconstruction, не обещание восстановить физически удалённый исходник.

### AL515.28 — Issue explanation adequacy receipt
Передать AL-80 completion/acceptance owner a version-pinned dossier with obligation coverage, limitations, reviewer and permitted use. AL-515 не выносит общий verdict о завершении чужой задачи.

### AL515.29 — Invalidate on material change
Изменение explanandum, task contract, context, target, evidence, model, abstraction, representation or owner receipt запускает stale/reopen check. Старые версии сохраняются.

### AL515.30 — Archive and expose explanation audit
Сохранить immutable explanation package, omissions rationale, failed alternatives, unresolved obligations, test results and supersession chain. Не продвигать новые canonical claims autonomously.

## 10. Status model

**Contract:** DRAFT, READY, PARTIALLY_SPECIFIED, BLOCKED, SUPERSEDED.

**Obligation:** REQUIRED, OPTIONAL, SATISFIED, PARTIALLY_SATISFIED, BLOCKED, UNKNOWN, NOT_APPLICABLE_WITH_REASON, CONFLICTED.

**Dossier:** IN_CONSTRUCTION, PARTIALLY_COVERED, REVIEW_REQUIRED, COMPLETE_WITH_LIMITATIONS, STALE, REJECTED, SUPERSEDED.

**Receipt dimensions:** PASS, PASS_WITH_LIMITATIONS, FAIL, UNKNOWN, NOT_ASSESSED, NOT_APPLICABLE_WITH_REASON.

**Overall receipt:** ADEQUATE_FOR_DECLARED_USE, ADEQUATE_WITH_LIMITATIONS, INADEQUATE, INDETERMINATE, BLOCKED, STALE.

The receipt is explicitly scoped. It must not be shortened to an unqualified “explanation is correct” or “the system understands”.

## 11. Failure modes

- **Question drift:** explanation answers a neighboring question; restore exact explanandum/contrast and rebuild coverage map.
- **Description masquerading as explanation:** facts are listed without explaining relations; classify mode and request missing explanatory pathway.
- **Prediction-to-causation leap:** predictive fit is presented as cause; downgrade claim or request causal owner evidence.
- **How-possibly presented as actual:** mark hypothesis status and evidence gap.
- **Mechanism gap:** intermediate entities/activities absent; expose missing links.
- **Circular explanation:** explanandum is redescribed as its own cause; flag circularity.
- **Unsupported detail:** fluent narrative has no source route; remove claim or mark conjecture.
- **Overcompression:** critical conditions, exceptions or qualifiers disappear; restore detail from source layer.
- **False completeness:** a tidy story excludes live alternatives; preserve alternatives and unresolved claims.
- **Unbounded depth:** details are added without serving an obligation; apply the declared stopping rule without deleting source knowledge.
- **Abstraction mismatch:** wrong level for audience/use; request AL-437/209 alternate representation.
- **Evidence mismatch:** evidence type cannot support claim type; route to AL-512/435/041.
- **Context transfer error:** source explanation is reused beyond domain; re-evaluate scope with AL-041/113/514.
- **Trace fabrication:** unavailable runtime lineage is narrated as observed; mark UNAVAILABLE and block reconstructibility.
- **Owner bypass:** local substitute mechanism is created; stop and route to canonical owner.
- **Fluency-as-understanding:** presentation quality is treated as operational comprehension; AL-436 owns understanding tests.
- **Global-score masking:** one composite score hides failed dimension; publish full vector and blocking failures.
- **Silent omission:** detail disappears without justification; restore and create OJR.
- **Stale receipt:** source/model/context revision changed; mark stale and reopen.
- **False reversibility:** presentation drill-down is confused with reconstruction of deleted source; state exact recovery limit.
- **Unauthorized promotion:** proposed explanation is promoted into canonical knowledge; route through governance.

## 12. Pseudocode

```text
BUILD_EXPLANATION_DOSSIER(explanation_contract):
    freeze explanandum, question, contrast, intended use and evidence cutoff
    request canonical target, context, claims, models, traces and owner receipts
    derive required explanatory obligations from contract and domain owners
    for each obligation:
        bind claim nodes, evidence routes, model/trace dependencies and tests
        if required owner/evidence is missing:
            preserve explicit gap; do not fabricate a bridge
    obtain AL-58 task-sufficiency and retention receipts where representation is compressed
    obtain AL-437/209 abstraction and semantic-preservation receipts
    obtain AL-512/513 claim/evidence and cross-representation receipts
    obtain AL-514 property significance receipts
    test contrast, mechanism continuity, boundaries, counterexamples and alternatives
    justify every presentation omission without deleting source records
    build linked overview, intermediate and detailed views
    request independent reconstruction and AL-80 acceptance review
    issue scoped receipt with limitations and reopen triggers
    archive immutable dossier; canonical promotion remains governed
```

## 13. Maturity and acceptance

L1 acceptance means the contract, owner boundaries, structures, procedures, invariants, views, validation plan and research basis are documented. It does not mean IThink can already generate faithful explanations.

Future runtime acceptance requires:
- frozen, domain-reviewed explanandum/contrast fixtures;
- ground-truth claim and evidence lineage;
- separate descriptive, predictive, causal, mechanistic, formal and normative cases;
- tests for missing intermediates, circularity, unsupported claims and overcompression;
- multi-level presentation with source drill-down;
- counterfactual and intervention tests only where causally identified and authorized;
- independent reviewer reconstruction;
- user/audience studies where communicative adequacy is claimed;
- version-change invalidation and governance tests;
- explicit energy/latency/memory costs under the actual hardware target.

No universal numeric threshold is set before domain-specific error costs and reviewer protocols are approved.

## 14. Governance

AL-515 cannot:
- alter canonical evidence, ontology, World Model, causal models or source records;
- declare a hypothesis factual;
- certify scientific truth, safety, legal compliance or engineering adequacy;
- choose a decision or execute an action;
- delete source detail because one explanation does not need it;
- infer that an explanation is understood because it is fluent;
- promote a candidate explanation into canonical knowledge without owner review and governance.

All dossiers and receipts are immutable, versioned and superseded rather than silently rewritten.

## 15. Research questions

1. How can obligation coverage be formalized across causal, functional, statistical, mathematical and normative explanation families without forcing them into one metric?
2. How can explanation depth be bounded while retaining cross-level mechanistic continuity?
3. How can omissions be justified when the full set of possible future questions is unknown?
4. How should explanatory alternatives be compared when they explain different contrasts or operate at different abstraction levels?
5. How can explanation usefulness to a human audience be separated from factual soundness and model fidelity?
6. How can compact explanatory views preserve the exact source lineage and allow safe drill-down under retention/privacy constraints?


## 16. Downstream presentation-ordering interface — AL-516

AL-515 owns explanatory obligation coverage, adequacy and reconstructibility. It does not choose a reader-facing sequence. AL-516 consumes the revision-pinned Explanation Adequacy Dossier (EAD), its obligation manifest, source lineage, assumptions, alternatives, caveats and unresolved gaps. AL-516 then constructs a typed dependency graph and progressive presentation plan. AL-516 MUST NOT alter AL-515 adequacy verdicts, infer missing explanatory obligations, or treat a presentation ordering as a causal or inferential proof. Missing or stale AL-515 receipts block or qualify the downstream plan. Canonical EAD records remain unchanged and reachable.


## AL-517 downstream interface — adaptation does not rewrite adequacy

AL-515 owns explanation obligations, adequacy and reconstructibility. AL-517 consumes its revision-pinned Explanation Adequacy Dossier and may select an alternate supported explanation path for a diagnosed gap. A learner's failure to understand does not invalidate a correct explanation or alter AL-515's adequacy verdict. Conversely, learner success does not prove that the explanation is complete or scientifically valid. Changes to canonical explanation content require the existing owner and assurance process.
