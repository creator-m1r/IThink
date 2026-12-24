# AL-AR04-150 — Сквозная целостность жизненного цикла синтеза алгоритмов

**Тип:** supplementary cross-owner assurance profile; не новый cognitive subsystem.  
**Канонический контур:** единый IThink, одна когнитивная идентичность, общий Working State и owner-native хранилища.  
**Maturity:** L1 / DOCUMENTARY / OWNER_REVIEW_REQUIRED.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Authority:** read-only cross-stage assurance; no synthesis execution, candidate promotion, self-model mutation or action authorization.

## 1. Назначение и установленный пробел

В репозитории уже существуют специализированные владельцы:
- **AL-124** — обнаружение неизвестных механизмов, выделение закономерностей и формирование кандидатов новых алгоритмов;
- **AL-125** — синтез алгоритмов из проверенных операций, типизированная композиция и проверка обобщения;
- **AL-126** — модель пространства поиска, доказуемое отсечение, повторное использование подструктур и ресурсно-ограниченный поиск;
- **AL-127** — построение и адаптация поисковых эвристик, накопление опыта и метаконтроль;
- **AL-128** — вычислительный бюджет, метарассуждение, распределение внимания и возобновляемое исполнение;
- **AL-442/584** — рассуждение, формальные выводы, гипотезы и proof-grounded conclusions;
- **AL-588** — полный жизненный цикл извлечения, индукции, проверки, оценки и управляемого продвижения алгоритмов/навыков;
- **AL-508 CSEA** — доказательство составной компетентности из версионированных навыков;
- **AL-599/603/630** — допуск доказательств, аргументация и формальная композиция контрактов;
- **AL-130/144/615/631** — происхождение, причинная реконструкция вычислений, фактическое использование входов и целостность когнитивных процедур;
- **AL-600/635** — координация пересмотра и assurance жизненного цикла обучения.

**Пробел не состоит в отсутствии алгоритма синтеза.** Он состоит в отсутствии единого сквозного assurance-контракта, который проверяет непрерывность и непротиворечивость передачи между уже существующими владельцами: discovery → specification → primitive admission → grammar → search → heuristic/meta-control → candidate generation → verification → counterexample routing → refinement → independent generalization → governance.

Без такого контракта локально корректные компоненты могут сформировать ложный сквозной вывод: heuristic preference может быть выдано за proof pruning; timeout — за UNSAT; candidate failure — за невозможность задачи; успешный пример — за обобщённый алгоритм; Registry proposal — за одобрение; доказанная корректность композиции — за приобретённую компетентность или разрешение на действие.

AL-150 не повторяет ни один из этих алгоритмов. Он проверяет **межэтапные доказательные обязательства, версии, состояния, границы вывода и owner handoffs**.

## 2. Предмет assurance

Единица анализа:

`SynthesisLifecycle = (TaskContract, SourceEvidence, PrimitiveVersions, GrammarRevision, SearchEpisode, HeuristicRevisions, ResourceBudget, CandidateVersions, VerificationReceipts, CounterexampleLineage, EvaluationSplit, OwnerDispositions)`

Изменение любого участника создаёт новую ревизию либо требует явного owner-native compatibility/invalidation receipt. Нельзя объединять свидетельства разных версий в одно доказательство без формального основания.

Основное различие статусов:
- **candidate generated** — получена гипотеза алгоритма;
- **structurally admissible** — кандидат удовлетворяет структурным ограничениям в объявленной модели;
- **formally verified within scope** — формальные обязательства закрыты в объявленной семантике и границах;
- **empirically tested** — выполнены тесты на заданных данных;
- **independently validated** — проверен независимый набор/процесс;
- **generalized within tested envelope** — обобщение подтверждено только в перечисленных режимах;
- **registered/proposed** — пакет передан реестру;
- **governance approved** — имеется решение владельца;
- **demonstrated competence** — имеется отдельная оценка AL-508;
- **authorized for action** — отдельное разрешение AL-575/586.

Ни один статус автоматически не выводится из другого.

## 3. Каноническая карта ответственности

| Участок | Владелец | AL-150 проверяет |
|---|---|---|
| Неизвестный механизм и novelty | AL-124 | Сохранение различия observation / hypothesis / mechanism / algorithm candidate и корректную передачу новых примитивов. |
| Декомпозиция и композиция операций | AL-125 | Непрерывность требований, grammar, primitive contracts и candidate lineage. |
| Search space, pruning, memoization | AL-126 | Доказательность отсечения, полноту frontier и точность stopping status. |
| Эвристики и search experience | AL-127 | Разделение preference, prediction и formal guarantee; distribution shift. |
| Бюджет и metareasoning | AL-128 | Ресурсные причины остановки, checkpoint compatibility и остаточные обязательства. |
| Вывод и proof | AL-442/584; AL-599/603/630 | Exact proof scope, assumptions, checker status и owner-native receipts. |
| Learning lifecycle | AL-588; AL-635 | Кандидат, оценка, продвижение, удержание и регрессия. |
| Составная компетентность | AL-508 CSEA | Отдельную доказательность способности выполнять композицию. |
| Provenance и reconstruction | AL-130/144/615/631 | Trace completeness, actual-use и причинные пределы объяснения. |
| Revision and invalidation | AL-443/600 | Историческую согласованность и зависимое повторное рассмотрение. |
| Permission and action | AL-575/586 | Отсутствие несанкционированного перехода от алгоритма к исполнению. |

AL-150 не создаёт вторую библиотеку операций, grammar registry, search tree, heuristic store, checkpoint manager, verifier, counterexample database, proof graph, candidate registry, learning engine, skill registry, memory, World Model, planner, scheduler, permission service или action controller.

## 4. Сквозная модель доказательств

Каждый переход между стадиями должен иметь:
1. exact input artifact IDs and revisions;
2. producer owner and consumer owner;
3. semantic contract and direction;
4. source/provenance and epistemic class;
5. assumptions, unknowns and exclusions;
6. transformation or decision applied;
7. expected output and acceptance conditions;
8. verification evidence and reviewer independence;
9. invalidation triggers;
10. failure, abstention and partial-result semantics.

Отсутствие receipt не заменяется успешным соседним этапом. Структурная валидность документа не доказывает корректность операции; корректность операции не доказывает достаточность набора примитивов; успешный поиск не доказывает полноту; независимая проверка кандидата не даёт разрешения на действие.

## 5. Семнадцать процедур AL-150

### AL150.01 — Pin the synthesis episode and immutable task contract

**Входы:** AL-125 TaskSpecification; AL-124 observation scope; AL-126 SearchState; AL-128 ResourceBudget; exact context and operation-library revisions.

**Операции:** Freeze goal predicate, observable success/failure conditions, input domain, environment, task-family scope, constraints, risk class, allowed operation families, resource budget, stopping rules and evaluation split. Bind the exact source observation and context snapshot. Distinguish a synthesis request from an execution request. Any change to goal, context, operation library, evaluator, budget or constraints creates a new episode revision.

**Выход:** Immutable SynthesisEpisodeScope and task-contract digest.

**Отказ/ограничение:** Missing or mutable scope fields yield SCOPE_UNRESOLVED. A natural-language objective without a testable effect remains a task-formulation hypothesis.

**Критерий проверки:** An independent reviewer can reconstruct exactly what was being synthesized and what would count as success.

### AL150.02 — Admit and classify source mechanisms and operation primitives

**Входы:** AL-124 CandidateEvidenceLedger; AL-125 OperationPrimitive/OperationVersion; AL-588 candidate evidence; AL-130 provenance; AL-508 competence dossiers.

**Операции:** For every candidate primitive record source, version, contract, epistemic class, evidence provenance, validation scope, known counterexamples, applicability envelope, permissions, side effects, resource profile and demonstrated support level. Separate observed operation, source-described procedure, inferred mechanism, candidate primitive and verified operation. Link to canonical owners; never infer operational competence from textual extraction.

**Выход:** Admitted primitive manifest with per-primitive evidence and applicability map.

**Отказ/ограничение:** Unknown, disputed, stale, merely described or unverified operations remain unavailable for claims requiring verified primitives; retain them as explicitly typed hypotheses if exploration allows.

**Критерий проверки:** Every operation used in a synthesized candidate has a pinned identity, contract and admissible evidence status.

### AL150.03 — Preserve discovery-to-synthesis boundary

**Входы:** AL-124 mechanism and novelty candidates; AL-125 missing primitive reports; AL-126 search grammar.

**Операции:** Classify each required operation as available verified primitive, available conditional primitive, candidate primitive, missing primitive or prohibited primitive. If a candidate requires a genuinely new mechanism, route the discovery question to AL-124 instead of silently inventing an operation inside AL-125. Preserve competing mechanisms and unresolved causal assumptions.

**Выход:** Primitive-gap and mechanism-routing assessment.

**Отказ/ограничение:** A missing primitive cannot be represented as a zero-cost identity step, implicit oracle or presumed capability. A mechanism hypothesis cannot satisfy an operation contract.

**Критерий проверки:** No candidate depends on an unregistered capability disguised as an existing operation.

### AL150.04 — Construct a specification-to-obligation map

**Входы:** AL-125 task decomposition and composite contract; AL-442/584 reasoning; AL-603 argument obligations; AL-630 composition semantics.

**Операции:** Decompose the goal into observable effects, intermediate predicates, safety constraints, data obligations, temporal conditions, resource bounds, side-effect limits and termination requirements. Map each requirement to a proof, test, source or owner-decision obligation and identify the authority that can discharge it. Preserve conjunctive, disjunctive and conditional logic; do not convert vague goals into arbitrary scalar scores.

**Выход:** Requirement/obligation trace matrix.

**Отказ/ограничение:** Unmapped or ambiguous requirements remain OPEN. Conflicting requirements route to canonical adjudication; synthesis must not select a convenient interpretation silently.

**Критерий проверки:** Every claimed output property traces to a declared requirement and a named verification obligation.

### AL150.05 — Freeze the candidate grammar and admissible composition operators

**Входы:** AL-125 CompositionSketch; AL-126 search-space model; AL-530 typed symbolic composition; AL-133/134 abstraction hierarchy.

**Операции:** Declare the permitted operation symbols, arities, data/control/state/temporal/resource/evidence edges, branch/loop constructs, recursion policy, adapters, composition depth/length bounds, parameter domains and forbidden constructions. Pin semantic rules for each operator. Distinguish syntactic search-space restrictions from semantic correctness requirements.

**Выход:** Versioned synthesis grammar and operator semantics.

**Отказ/ограничение:** An omitted operator is outside the search space, not proven impossible. An operator with unknown semantics cannot be used in a proof-bearing candidate.

**Критерий проверки:** The search space is explicit, finite or otherwise bounded as declared, and reproducible.

### AL150.06 — Bind the search episode to AL-126 state and pruning evidence

**Входы:** AL-126 SearchNode/SearchEdge/SearchState; proof-pruning receipts; canonicalization and memoization evidence.

**Операции:** Record root state, node identity, parent/child relation, selected operation, partial bindings, accumulated constraints, open obligations, cost bounds, canonicalization version, memoization keys and branch disposition. Every branch is either expanded, pending, proof-pruned, heuristically deferred, resource-unexpanded or interrupted. Preserve the exact reason and proof for each disposition.

**Выход:** Search-state manifest and branch-disposition ledger.

**Отказ/ограничение:** Only AL-126 sound proof conditions may mark a branch PRUNED_PROVEN_*. Heuristic ranking, beam cutoff and budget exhaustion never count as proof of impossibility.

**Критерий проверки:** A reviewer can distinguish a proven-empty search space from a search that stopped early.

### AL150.07 — Qualify heuristic influence without converting preference into proof

**Входы:** AL-127 SearchEpisode/HeuristicModel/HeuristicEvidence; AL-126 admissible lower bounds and pruning rules.

**Операции:** For each heuristic pin training/evaluation provenance, features, objective, calibration, distribution, confidence interval, known failure modes and whether it affects ordering, selection, beam retention or admissible bounds. Trace every heuristic-driven defer/drop decision. Keep learned estimates separate from formal admissible bounds. Detect distribution shift and trigger owner-defined fallback or abstention.

**Выход:** Heuristic influence map and guarantee-class ledger.

**Отказ/ограничение:** A learned heuristic cannot justify proof pruning unless separately proven admissible for the exact domain. Out-of-distribution estimates are UNKNOWN and cannot silently guide hard exclusion.

**Критерий проверки:** No heuristic preference is reported as a correctness, completeness or optimality guarantee.

### AL150.08 — Account for metareasoning and resource-budget effects

**Входы:** AL-128 ResourceBudget/ValueOfComputation/Checkpoint; AL-126 resource-bounded search; AL-127 strategy adaptation.

**Операции:** Record budget allocation among candidate generation, expansion, verification, counterexample search, replay, independent review and meta-level analysis. Include CPU, memory, storage, energy, latency, context, external calls and reserve. Distinguish planned, measured and estimated consumption. Explain why computation was allocated, stopped, resumed or denied.

**Выход:** Resource allocation and computation-value report.

**Отказ/ограничение:** Budget exhaustion yields RESOURCE_LIMIT/INTERRUPTED, not UNSAT, INVALID or NO_SOLUTION. A checkpoint is resumable only under exact compatible revisions and owner guarantees.

**Критерий проверки:** The search result states what the budget enabled, what it prevented and how remaining obligations were affected.

### AL150.09 — Generate and preserve diverse candidate hypotheses

**Входы:** AL-125 candidate generation and alternative ranking; AL-124 competing mechanisms; AL-127 strategy portfolio; AL-590 creative synthesis.

**Операции:** Generate candidate compositions under pinned grammar and explicit constraints. Preserve materially distinct decompositions, operator choices, orderings, control structures and assumptions. Record generation path, novelty basis, diversity criterion, duplicate/equivalence evidence and reasons for rejection. Avoid collapsing candidates solely because they share surface structure or similar heuristic score.

**Выход:** Versioned candidate portfolio with structural diversity and generation lineage.

**Отказ/ограничение:** A single high-ranked candidate is not the unique solution. Equivalence is claimed only under a declared semantic relation and scope.

**Критерий проверки:** The retained portfolio exposes meaningful alternatives and their distinct assumptions.

### AL150.10 — Verify candidates against the original specification

**Входы:** AL-442/584 reasoning and formal proof; AL-630 contracts; AL-599 evidence admission; AL-125 independent validation.

**Операции:** Evaluate each candidate against the frozen original requirements, not only the relaxed examples used during generation. Separate static/type/contract checks, formal proof, bounded model checking, empirical tests, source review and human review. Bind checker identity/version, assumptions, completeness, solver status, proof artifacts and unsatisfied obligations. A timeout or unsupported theory is UNKNOWN.

**Выход:** Candidate verification dossier with dimension-specific verdicts.

**Отказ/ограничение:** SAT/UNSAT/UNKNOWN, bounded/unbounded, proof/test and solver outcomes remain distinct. Generator self-assertion or same-model self-critique is not independent verification.

**Критерий проверки:** Each positive claim has a matching verification method whose scope covers the exact claim.

### AL150.11 — Generate, classify and route counterexamples

**Входы:** AL-588.18 counterexample/falsification; AL-124 candidate falsification; AL-126 search counterexamples; AL-443 diagnosis; AL-145 causal fault diagnosis.

**Операции:** For every failed check classify the counterexample as specification defect, primitive-contract violation, invalid binding, topology defect, semantic mismatch, missing primitive, resource failure, verifier limitation, environment mismatch or candidate-specific defect. Preserve original counterexample, minimized form, reproducibility, scope and confidence in classification. Route correction to the owning stage; do not automatically weaken the specification.

**Выход:** Counterexample classification and owner-routing receipt.

**Отказ/ограничение:** Unclassified counterexamples remain UNRESOLVED and block stronger readiness. A counterexample may refute a candidate without refuting the task specification or all candidates.

**Критерий проверки:** The system can explain which assumption or candidate property failed and why the failure was routed to a specific owner.

### AL150.12 — Control refinement loops and prevent specification drift

**Входы:** AL-125 candidate revision; AL-126 incremental search; AL-127 adaptive heuristics; AL-443 belief revision; AL-600 dependency impact.

**Операции:** A refinement iteration must bind parent candidate, new counterexample/evidence, changed assumptions/constraints/grammar, exact transformation and expected effect. Preserve the original specification digest. Any proposed specification relaxation is a separate owner-reviewed interpretation revision, never an invisible patch. Revalidate every property invalidated by changed primitives, rules, heuristics or context.

**Выход:** Refinement lineage graph and invalidation report.

**Отказ/ограничение:** No-progress loops, oscillation, repeated counterexamples, non-monotone changes and specification drift trigger bounded stop/escalation. Monotonicity is asserted only when the formal relation proves it.

**Критерий проверки:** Every iteration is causally traceable and cannot silently make the problem easier to obtain a passing candidate.

### AL150.13 — Preserve partial results, stopping reasons and completeness limits

**Входы:** AL-126 anytime and completeness control; AL-128 interruptibility/checkpoints; AL-616 partial result semantics.

**Операции:** At each safe point record incumbent candidates, unexpanded frontier, unresolved obligations, deferred branches, proof-pruned branches, budget spent, next safe action and resume compatibility. Distinguish FOUND_CANDIDATE, VERIFIED_WITHIN_BOUND, SEARCH_EXHAUSTED_WITHIN_GRAMMAR, PROVEN_UNSAT_WITHIN_MODEL, RESOURCE_LIMIT, INTERRUPTED, UNKNOWN and NOT_RUN.

**Выход:** Partial synthesis snapshot and exact stopping/completeness receipt.

**Отказ/ограничение:** No complete-search claim unless grammar, bounds, all branches and proof conditions justify it. Partial results remain partial after serialization or handoff.

**Критерий проверки:** A consumer cannot mistake a best-so-far result for an exhaustive or optimal solution.

### AL150.14 — Validate generalization on independent compositional regimes

**Входы:** AL-125 independent task set; AL-588.16/.17/.21/.22; AL-508 CSEA; AL-518 transfer assurance.

**Операции:** Separate candidate-generation examples, tuning data, counterexample-discovery data, validation tasks and final holdout tasks. Evaluate new combinations of known primitives, increased length/depth, reordered operations, novel branches, domain shifts, resource changes and perturbations. Track transfer separately from memorization, retrieval and analogy. Preserve leakage checks and task lineage.

**Выход:** Independent generalization and transfer report.

**Отказ/ограничение:** No independent split or leakage audit yields UNASSESSED. Passing a finite holdout does not prove universal correctness outside a formal proof domain.

**Критерий проверки:** The claimed generalization dimensions are individually measured and bounded by tested regimes.

### AL150.15 — Reconstruct provenance and causal contribution of each result

**Входы:** AL-130 trace/provenance; AL-144 internal computation causality; AL-631 procedure integrity; AL-615 actual input-use binding; AL-607 output attribution.

**Операции:** For each candidate and verdict reconstruct exact inputs, primitive versions, search decisions, heuristic decisions, resource events, verifier operations, counterexamples, transformations and output clauses. Distinguish available context from actually consumed inputs, correlation from causal contribution and proof source from generator source. Preserve producer/verifier dependencies and provenance-of-provenance.

**Выход:** Cross-stage synthesis provenance and clause-level attribution package.

**Отказ/ограничение:** No attribution beyond observed trace and owner-qualified causal evidence. Missing trace segments remain missing; reconstruction does not invent hidden cognition.

**Критерий проверки:** A reviewer can trace why a candidate exists, which evidence supports it and which operations actually influenced the verdict.

### AL150.16 — Handoff to canonical candidate, learning and competence owners

**Входы:** Algorithm Candidate Registry; AL-588 learning lifecycle; AL-508 competence evidence; AL-635 learning assurance; AL-577 self-model; AL-575/586 action governance.

**Операции:** Assemble a complete candidate package: exact specification, grammar, primitive manifest, candidate graph, proof/test evidence, counterexamples, alternatives, search completeness, resource profile, transfer envelope, provenance, open obligations, reviewer independence and lifecycle proposal. Route registration, learning, competence, self-model and execution decisions to their canonical owners. Distinguish algorithm candidate, approved knowledge, demonstrated skill, scoped capability and action permission.

**Выход:** Owner-specific handoff package and disposition receipts.

**Отказ/ограничение:** Registry proposal is not approval; AL-588 promotion is not AL-508 competence; competence is not AL-575 authorization; no profile-level transition changes canonical state.

**Критерий проверки:** Each downstream owner receives only the evidence and decision request within its authority.

### AL150.17 — Audit end-to-end lifecycle closure and trigger revalidation

**Входы:** AL-600 dependency impact; AL-631 end-to-end procedure integrity; AL-635 learning evidence assurance; AL-130 provenance; AL-150 cross-stage dossier.

**Операции:** Compare the synthesis episode's exact participant revisions against all owner receipts. Detect missing stage, incompatible version, stale evidence, unresolved counterexample, changed grammar, invalidated proof, drifted heuristic, altered budget, missing reviewer or unauthorized lifecycle transition. Produce a read-only closure matrix and revalidation obligations for every affected candidate.

**Выход:** Cross-stage lifecycle closure assessment.

**Отказ/ограничение:** Any missing required owner receipt, unresolved invalidation or revision mismatch yields OPEN/BLOCKED/STALE. No stage locally resolves a conflict belonging to another owner.

**Критерий проверки:** The final assessment reports exactly which lifecycle gates are closed, conditional, open or stale.

## 6. Нормативные инварианты

Определено **96 инвариантов в восьми группах**.

- **AL150-INV-001 (scope-and-identity):** Every synthesis episode has an immutable identity and task-contract revision.
- **AL150-INV-002 (scope-and-identity):** The target predicate is explicit or the episode remains unformalized.
- **AL150-INV-003 (scope-and-identity):** Input domain, environment and task family are pinned separately.
- **AL150-INV-004 (scope-and-identity):** A change to goal or success criteria creates a new episode revision.
- **AL150-INV-005 (scope-and-identity):** Candidate identity is separate from task identity and source observation identity.
- **AL150-INV-006 (scope-and-identity):** Every operation primitive is pinned to an immutable version.
- **AL150-INV-007 (scope-and-identity):** Context snapshot and temporal cutoff are recorded.
- **AL150-INV-008 (scope-and-identity):** Evaluation split is declared before candidate tuning.
- **AL150-INV-009 (scope-and-identity):** Synthesis request is not an execution authorization.
- **AL150-INV-010 (scope-and-identity):** A mutable alias cannot stand in for an exact primitive version.
- **AL150-INV-011 (scope-and-identity):** Every output claim is scoped to the pinned episode.
- **AL150-INV-012 (scope-and-identity):** Missing scope data remains UNKNOWN, not inferred.
- **AL150-INV-013 (primitive-evidence):** Source-described operations are not automatically executable primitives.
- **AL150-INV-014 (primitive-evidence):** Every primitive has an explicit input/output and side-effect contract.
- **AL150-INV-015 (primitive-evidence):** Evidence status and competence status are separate dimensions.
- **AL150-INV-016 (primitive-evidence):** Applicability envelope is preserved per primitive.
- **AL150-INV-017 (primitive-evidence):** Counterexamples and known limitations travel with the primitive.
- **AL150-INV-018 (primitive-evidence):** Stale or revoked primitives invalidate dependent candidate claims.
- **AL150-INV-019 (primitive-evidence):** Missing primitives cannot be silently synthesized as identity operations.
- **AL150-INV-020 (primitive-evidence):** Novel mechanisms route to AL-124 discovery governance.
- **AL150-INV-021 (primitive-evidence):** Primitive reuse requires compatible task and environment scope.
- **AL150-INV-022 (primitive-evidence):** Tool/human assistance is explicitly attributed.
- **AL150-INV-023 (primitive-evidence):** Licensing/privacy constraints apply to every reused source.
- **AL150-INV-024 (primitive-evidence):** Operation-library revision invalidates affected search states.
- **AL150-INV-025 (specification-and-grammar):** Every task requirement maps to a verification obligation or remains open.
- **AL150-INV-026 (specification-and-grammar):** Logical modality and quantifier scope are preserved during decomposition.
- **AL150-INV-027 (specification-and-grammar):** The grammar and allowed operators are versioned.
- **AL150-INV-028 (specification-and-grammar):** Syntactic bounds are not presented as semantic impossibility proofs.
- **AL150-INV-029 (specification-and-grammar):** Unknown operator semantics block proof-bearing use.
- **AL150-INV-030 (specification-and-grammar):** Adapters are explicit operations with contracts and provenance.
- **AL150-INV-031 (specification-and-grammar):** Cycles and recursion have explicit bounds or termination obligations.
- **AL150-INV-032 (specification-and-grammar):** Alternative decompositions remain addressable.
- **AL150-INV-033 (specification-and-grammar):** Specification relaxation requires owner-reviewed revision.
- **AL150-INV-034 (specification-and-grammar):** The frozen original specification remains retrievable.
- **AL150-INV-035 (specification-and-grammar):** Safety and side-effect constraints cannot be traded away by heuristic score.
- **AL150-INV-036 (specification-and-grammar):** Unmapped requirements prevent complete verification.
- **AL150-INV-037 (search-and-heuristics):** Every search node and branch has a stable identity within its episode.
- **AL150-INV-038 (search-and-heuristics):** Every branch disposition has an explicit typed reason.
- **AL150-INV-039 (search-and-heuristics):** Proof pruning requires a sound proof for the exact model and scope.
- **AL150-INV-040 (search-and-heuristics):** Heuristic preference never becomes proof of impossibility.
- **AL150-INV-041 (search-and-heuristics):** Beam exclusion and resource truncation remain visible.
- **AL150-INV-042 (search-and-heuristics):** Memoized results are reused only under exact compatible dependencies.
- **AL150-INV-043 (search-and-heuristics):** Learned heuristic provenance and calibration are recorded.
- **AL150-INV-044 (search-and-heuristics):** Distribution shift invalidates unsupported heuristic guarantees.
- **AL150-INV-045 (search-and-heuristics):** Search strategy changes are recorded as events, not overwritten.
- **AL150-INV-046 (search-and-heuristics):** Search completeness is relative to declared grammar and bounds.
- **AL150-INV-047 (search-and-heuristics):** Unexpanded branches remain in the frontier ledger.
- **AL150-INV-048 (search-and-heuristics):** Heuristic lower/upper bounds carry their formal guarantee class.
- **AL150-INV-049 (verification-and-counterexamples):** Verification is against the original frozen specification.
- **AL150-INV-050 (verification-and-counterexamples):** Generator and verifier independence is explicitly assessed.
- **AL150-INV-051 (verification-and-counterexamples):** Solver UNKNOWN and timeout never count as PASS or UNSAT.
- **AL150-INV-052 (verification-and-counterexamples):** Bounded proof claims name their bounds.
- **AL150-INV-053 (verification-and-counterexamples):** Empirical test evidence is not substituted for formal proof.
- **AL150-INV-054 (verification-and-counterexamples):** Every counterexample preserves its original source and context.
- **AL150-INV-055 (verification-and-counterexamples):** Counterexample classification may remain unresolved.
- **AL150-INV-056 (verification-and-counterexamples):** A candidate failure does not refute all candidate alternatives.
- **AL150-INV-057 (verification-and-counterexamples):** A verifier limitation does not imply candidate correctness.
- **AL150-INV-058 (verification-and-counterexamples):** Proof artifacts bind exact candidate, grammar and primitive revisions.
- **AL150-INV-059 (verification-and-counterexamples):** Counterexample minimization preserves the failure predicate.
- **AL150-INV-060 (verification-and-counterexamples):** Open proof obligations prevent stronger verdicts.
- **AL150-INV-061 (refinement-and-termination):** Every refinement records its parent candidate and exact delta.
- **AL150-INV-062 (refinement-and-termination):** Every changed assumption is explicitly named.
- **AL150-INV-063 (refinement-and-termination):** Original task requirements are not silently weakened.
- **AL150-INV-064 (refinement-and-termination):** No-progress and oscillation conditions have bounded stop rules.
- **AL150-INV-065 (refinement-and-termination):** Non-monotone transformations are identified and revalidated.
- **AL150-INV-066 (refinement-and-termination):** A new counterexample triggers owner-routed diagnosis.
- **AL150-INV-067 (refinement-and-termination):** A candidate can be suspended without deleting its history.
- **AL150-INV-068 (refinement-and-termination):** Termination status is distinct from success status.
- **AL150-INV-069 (refinement-and-termination):** Partial candidates remain available with limitations.
- **AL150-INV-070 (refinement-and-termination):** Checkpoint resume requires exact compatible dependencies.
- **AL150-INV-071 (refinement-and-termination):** Interruption does not erase the unresolved frontier.
- **AL150-INV-072 (refinement-and-termination):** Resource exhaustion never becomes a negative correctness result.
- **AL150-INV-073 (generalization-and-provenance):** Generation, tuning, counterexample and final holdout data are separated.
- **AL150-INV-074 (generalization-and-provenance):** Leakage checks are part of independent evaluation.
- **AL150-INV-075 (generalization-and-provenance):** Length, depth, recombination and domain transfer are separate dimensions.
- **AL150-INV-076 (generalization-and-provenance):** A finite holdout does not establish universal correctness.
- **AL150-INV-077 (generalization-and-provenance):** Negative transfer and regression remain visible.
- **AL150-INV-078 (generalization-and-provenance):** Each result has source and transformation lineage.
- **AL150-INV-079 (generalization-and-provenance):** Available context is distinct from actual input consumption.
- **AL150-INV-080 (generalization-and-provenance):** Causal contribution requires owner-qualified evidence.
- **AL150-INV-081 (generalization-and-provenance):** Shared generator/verifier dependencies are disclosed.
- **AL150-INV-082 (generalization-and-provenance):** Missing trace segments remain explicit unknowns.
- **AL150-INV-083 (generalization-and-provenance):** Historical evidence cannot be backdated to a prior episode.
- **AL150-INV-084 (generalization-and-provenance):** Generalization claims cannot exceed tested or formally proven scope.
- **AL150-INV-085 (governance-and-closure):** Candidate registry admission is not canonical approval.
- **AL150-INV-086 (governance-and-closure):** AL-588 retains governed learning and promotion authority.
- **AL150-INV-087 (governance-and-closure):** AL-508 retains composite competence and readiness authority.
- **AL150-INV-088 (governance-and-closure):** AL-577 retains self-model capability awareness authority.
- **AL150-INV-089 (governance-and-closure):** AL-575/586 retain authorization and action execution authority.
- **AL150-INV-090 (governance-and-closure):** AL-600 retains cross-owner revision impact coordination.
- **AL150-INV-091 (governance-and-closure):** AL-631 retains cognitive procedure integrity assurance.
- **AL150-INV-092 (governance-and-closure):** AL-635 retains learning evidence integrity and promotion assurance.
- **AL150-INV-093 (governance-and-closure):** Owner disagreement remains conflicted until canonical adjudication.
- **AL150-INV-094 (governance-and-closure):** Every required owner receipt is exact-version bound.
- **AL150-INV-095 (governance-and-closure):** Read-only closure assessment cannot mutate canonical owner state.
- **AL150-INV-096 (governance-and-closure):** L1 documentation does not imply a runtime synthesizer or validated algorithm.

## 7. Read-only projections

1. **SynthesisEpisodeScope.**
2. **TaskRequirementObligationTrace.**
3. **AdmittedPrimitiveEvidenceManifest.**
4. **PrimitiveGapAndMechanismRouting.**
5. **VersionedSynthesisGrammar.**
6. **SearchBranchDispositionLedger.**
7. **HeuristicGuaranteeInfluenceMap.**
8. **MetareasoningResourceAllocation.**
9. **CandidatePortfolioAndDiversity.**
10. **CandidateVerificationDossier.**
11. **CounterexampleClassificationAndRouting.**
12. **RefinementLineageAndInvalidation.**
13. **PartialResultAndCompletenessReceipt.**
14. **IndependentGeneralizationReport.**
15. **CrossStageProvenanceAttribution.**
16. **CanonicalOwnerHandoffMatrix.**
17. **LifecycleGateClosureAssessment.**
18. **SynthesisLifecycleEvidenceDossier.**

Проекции вычисляются только из owner-native записей и точных версий. Они не являются новыми каноническими таблицами, реестрами или источниками истины.

## 8. Состояния сквозного цикла

- `SCOPE_UNRESOLVED`
- `TASK_SPECIFIED`
- `PRIMITIVES_INCOMPLETE`
- `GRAMMAR_PINNED`
- `SEARCH_IN_PROGRESS`
- `CANDIDATE_GENERATED`
- `STRUCTURALLY_ADMISSIBLE`
- `VERIFICATION_PENDING`
- `FORMALLY_VERIFIED_WITHIN_SCOPE`
- `EMPIRICALLY_TESTED`
- `COUNTEREXAMPLE_OPEN`
- `REFINEMENT_REQUIRED`
- `INDEPENDENTLY_VALIDATED_WITHIN_SCOPE`
- `RESOURCE_LIMITED`
- `INTERRUPTED_RESUMABLE`
- `SEARCH_EXHAUSTED_WITHIN_DECLARED_GRAMMAR`
- `PROVEN_UNSAT_WITHIN_DECLARED_MODEL`
- `CANDIDATE_PROPOSED`
- `GOVERNANCE_PENDING`
- `GOVERNANCE_APPROVED_FOR_DEFINED_SCOPE`
- `COMPETENCE_NOT_ASSESSED`
- `CONFLICTED`
- `STALE`
- `UNKNOWN`
- `NOT_RUN`

Состояния не образуют обязательную линейную шкалу. Например, кандидат может быть формально проверен, но не эмпирически испытан; может быть эмпирически успешен, но не доказан; может быть одобрен как алгоритм для узкой области, но не освоен как навык.

## 9. Критерии доказуемого отсечения и остановки

Допустимые причины исключения ветви:
- доказанное противоречие точным ограничениям;
- доказанная несовместимость контрактов;
- доказанная доминация при корректной границе стоимости;
- доказанная эквивалентность в объявленной семантике и scope.

Недопустимо выдавать за доказательство:
- низкий heuristic score;
- отсутствие найденного примера;
- ограничение beam width;
- timeout;
- исчерпание CPU/memory/context budget;
- недоступность solver theory;
- неполноту источников;
- отсутствие counterexample в конечном наборе испытаний.

Любая такая ситуация сохраняет ветвь как deferred, unexpanded, interrupted или UNKNOWN. `PROVEN_UNSAT_WITHIN_DECLARED_MODEL` допустим только при доказанной полноте перебора/решения относительно точной грамматики, границ и семантики.

## 10. Независимость проверки и корректность refinement

Генератор, обучающая выборка эвристики, verifier, counterexample oracle и holdout evaluator могут иметь общие источники ошибок. Независимость оценивается по общим моделям, данным, преобразованиям, спецификациям, коду, допущениям и организационным решениям, а не только по разным именам инструментов.

Контрпример может:
- опровергнуть конкретного кандидата;
- сузить его область применимости;
- обнаружить дефект primitive contract;
- показать недостаток grammar;
- выявить неполноту спецификации;
- обнаружить ограничение verifier.

Он не доказывает автоматически, что задача неразрешима или что все альтернативы неверны.

Refinement обязан сохранить исходную задачу и историю. Любое ослабление требований, изменение области или исключение неудобного примера оформляется отдельной ревизией с owner approval. Повторяющийся counterexample без прогресса, oscillation, invalidation storm и budget exhaustion имеют явные stop conditions.

## 11. Handoff и governance

Итоговый пакет передаётся по отдельным назначениям:
- AL-124 — если требуется новая закономерность или неизвестный механизм;
- AL-125 — если требуется новая композиция операций;
- AL-126 — если проблема в search space, pruning или completeness;
- AL-127 — если проблема в эвристике, её переносе или метаконтроле;
- AL-128 — если проблема в бюджете, checkpoint или прерывании;
- AL-442/584/599/603/630 — для вывода, доказательства, аргументации и формальной композиции;
- AL-588/635 — для learning proposal, evaluation и governed promotion;
- AL-508 — для доказательства составной компетентности;
- AL-575/586 — для отдельного решения об исполнении.

Никакая передача не меняет состояние владельца автоматически. Отсутствующие или конфликтующие owner receipts оставляют итог OPEN/CONFLICTED.

## 12. Validation plan

Companion plan: `docs/experiments/150_AL150_ALGORITHM_SYNTHESIS_LIFECYCLE_VALIDATION_PLAN.md`.

**64 prospective scenarios SLC-001…SLC-064**, all `NOT_STARTED`. Они покрывают восемь групп: scope/identity, primitive evidence, specification/grammar, search/heuristics, verification/counterexamples, refinement/termination, generalization/provenance, governance/closure.

## 13. Research basis and limits

- Constrained synthesis from component libraries formalizes the task as constructing a network of components that satisfies a specification; the general problem is undecidable, while bounded variants are decidable under explicit restrictions but computationally hard. The paper studies CEGIS and assume-guarantee contracts. https://doi.org/10.1016/j.scico.2018.10.003
- Program synthesis research separates candidate generation from verification and uses counterexamples to refine the candidate search; finite examples alone do not prove the full specification. https://pmc.ncbi.nlm.nih.gov/articles/PMC5597726/
- CEGIS formulations explicitly separate synthesis over a restricted sample from verification against the original specification, with counterexamples returned to refine subsequent candidates. https://www.cs.cmu.edu/~aldrich/courses/17-355/notes/notes13-synthesis.pdf

These sources motivate the separation of generator/verifier, exact synthesis bounds, counterexample feedback and honest completeness claims. They do not prove that IThink implements a synthesizer, verifier or CEGIS loop.

## 14. Maturity and prohibited claims

L1 documentary assurance only. No algorithm synthesis runtime, grammar interpreter, search engine, heuristic learner, solver, verifier, counterexample generator, checkpoint manager, candidate registry, learning engine, benchmark, SQL schema or deployed algorithm is implemented by this profile. No algorithm correctness, AGI capability or autonomous self-improvement is claimed.

All 64 scenarios remain `NOT_STARTED`. No tests, CI, GitHub Actions, builds, database writes, migrations, runtime execution, simulations, interventions, owner API mutations, candidate promotion, memory/self-model writes, permissions, deployments or consequential actions are authorized by AL-150.


## AL-151 interface — abstract-operation semantic refinement

AL-150 remains the cross-stage owner of algorithm synthesis lifecycle continuity. AL-151 supplies a specialized semantic/refinement dossier for abstraction-derived operators: exact invariant source, signature, alpha/gamma correspondence, abstract transformer obligations, semantic laws, concrete realization receipts, transfer envelope and counterexamples. AL-150 consumes this dossier as one stage in synthesis lifecycle closure; AL-151 does not replace AL-150's end-to-end owner coordination.
