# AL-AR04-152 — Assurance соответствия математических законов, эмпирических свидетельств и инвариантности

**Тип:** supplementary cross-owner law-claim assurance profile.  
**Parent:** stacked on AL-AR04-151 / PR #433 branch.  
**Maturity:** L1 / DOCUMENTARY / OWNER_REVIEW_REQUIRED.  
**Authority:** read-only evidence closure; no law discovery engine, theorem prover, experiment execution, certification authority or knowledge mutation.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение и точный архитектурный пробел

В IThink уже существуют владельцы всех основных этапов открытия:
- AL-138 — математические объекты, формальные теории, гипотезы, инварианты, контрпримеры и доказательства;
- AL-215 — физические теории, параметры, размерности, симметрии, ограничения, законы сохранения и PhysicalClaim;
- AL-133 — абстракция и обнаружение кандидатов инвариантов;
- AL-137 — научные гипотезы, символьное обнаружение уравнений, экспериментальные следствия и пересмотр теорий;
- AL-566 — независимость свидетельств, репликация, статистическая оценка и сертификация знания;
- AL-520 — зависимость источников и накопительный синтез;
- AL-589 — единый исследовательский цикл.

**AL-152 не открывает законы вместо этих владельцев.** Он закрывает доказательную границу между разными типами утверждений, которые могут выглядеть одинаково в тексте или формуле, но требуют разных способов обоснования.

Например, запись (E=mc^2) может рассматриваться как математическая формула внутри заданной теории, как следствие набора аксиом, как физическое утверждение о наблюдаемых величинах или как часть модели измерения. Это не один и тот же статус. Формальное доказательство условного утверждения не доказывает, что его предпосылки адекватно описывают природу; эмпирическое соответствие данных не превращает найденную формулу в математическую теорему.

Задача AL-152 — обеспечить, чтобы переходы между следующими слоями были явными и проверяемыми:
1. обнаруженная повторяемость/инвариант;
2. формулировка математического закона;
3. теорема в конкретной формальной теории;
4. соответствие теоретических переменных наблюдаемым величинам;
5. эмпирическая поддержка в заданном режиме;
6. физическая/механистическая интерпретация;
7. независимая репликация и owner-native принятие;
8. ограниченное использование в модели мира.

## 2. Канонические владельцы и запрет дублирования

| Область | Канонический владелец | Что делает AL-152 |
|---|---|---|
| Математические гипотезы и доказательства | AL-138 | Проверяет полноту связи формулировки, теории, доказательных обязательств и exact proof receipts. |
| Физические законы, параметры и размерности | AL-215 | Проверяет соответствие PhysicalClaim, модели, параметров, симметрий, conservation obligations и измерений. |
| Обнаружение инвариантов и обобщение | AL-133 | Проверяет границы инвариантного утверждения и тип переноса, не повторяя поиск кандидатов. |
| Научные гипотезы и экспериментальные следствия | AL-137 | Проверяет связь кандидата, конкурирующих гипотез, предсказаний, фальсификации и протокола. |
| Сертификация свидетельств | AL-566 | Потребляет независимые оценки, репликации и ограничения свидетельств; не присваивает сертификат сам. |
| Зависимость и накопительный синтез | AL-520 | Потребляет source/study/result dependence и предотвращает ложное умножение подтверждений. |
| Единый исследовательский цикл | AL-589 | Потребляет закрытый dossier в составе общего цикла исследования. |
| Межпредставительная связь | AL-513 | Потребляет owner-native correspondence and loss receipts. |
| Изменение согласованной модели мира | AL-510 | Передаёт только версионированное предложение и invalidation scope. |
| Provenance/replay | AL-130/144 | Использует exact source, execution and derivation lineage. |

AL-152 не создаёт вторую Theory Registry, Law Registry, theorem library, evidence store, experiment planner, symmetry engine, conservation engine, causal graph, World Model, memory, knowledge certifier, proof kernel или physical simulator.

## 3. Типы утверждений и независимые измерения

Минимальная классификация:
- **FORMAL_THEOREM:** вывод относительно точной формальной теории, аксиом и правил.
- **EMPIRICAL_REGULARITY:** повторяемая структура наблюдений в заданном протоколе и популяции.
- **PHENOMENOLOGICAL_RELATION:** уравнение, описывающее наблюдаемые величины без обязательного механистического объяснения.
- **CONSTITUTIVE_RELATION:** отношение, задающее свойства/ответ материала или системы внутри модели.
- **MECHANISTIC_CLAIM:** утверждение о процессе или причинной структуре.
- **PHYSICAL_LAW_CLAIM:** физическое утверждение с точной теоретической рамкой, измерительными соответствиями и эмпирическими ограничениями.
- **UNRESOLVED_CLAIM:** смысл, класс или область утверждения ещё не определены.

Статусы нельзя сводить к одному confidence score. Минимальный вектор:
[
L=(F,M,E,R,T,G)
]
где:
- (F) — формальная выводимость/доказательство;
- (M) — соответствие математической модели заявленной семантике;
- (E) — эмпирическая поддержка;
- (R) — независимость и воспроизводимость;
- (T) — допустимость переноса между режимами/доменами;
- (G) — каноническое owner disposition/governance.

Значения каждого измерения: `SUPPORTED_WITHIN_SCOPE`, `CONDITIONALLY_SUPPORTED`, `REFUTED_WITHIN_SCOPE`, `UNKNOWN`, `NOT_ASSESSED`, `STALE`, `CONFLICTED`, `NOT_RUN`. Они не обязаны быть линейно упорядочены.

## 4. Формальная модель инвариантности и сохранения

Пусть (X) — пространство состояний, (T_g:X	o X) — преобразование с параметром (g), (Dsubseteq X) — область допустимости, (Q:X	o Y) — кандидатная величина/наблюдаемая функция.

Инвариантность относительно заданного семейства преобразований означает:
[
Q(T_g(x))=Q(x), quad xin D_g
]
для точно определённых (D_g), (g) и семантики равенства. Для approximate invariance задаются метрика, допуск и бюджет неопределённости; приближённое сохранение не переписывается как точное.

Если (T_g) объявляется групповым действием, необходимо проверить композицию, единицу, обратимость и закон действия. Если этих свойств нет, семейство может быть полугруппой, моноидом, частичным действием или просто набором допустимых возмущений. Название «симметрия» не заменяет структурную проверку.

Для динамики (x(t)), заданной (dot{x}=f(x,t)), кандидатная сохраняемая величина требует:
[
rac{d}{dt}Q(x(t),t)=

abla_x Qcdot f+partial_t Q=0
]
при объявленных предпосылках, регулярности, ограничениях и области определения. Для дискретной динамики (x_{k+1}=F(x_k)):
[
Q(F(x))=Q(x)
]
либо явно задаётся balance law с потоками, источниками и стоками.

Это формальные формы обязательств, а не утверждение, что IThink уже имеет динамический решатель или proof kernel. Связь симметрии и сохранения через теоремы типа Нётер допустима только при проверенных предпосылках конкретной теории; не всякая симметрия означает любую желаемую сохраняемую величину.

## 5. Четырнадцать процедур AL-152

### AL152.01 — Register and classify the law claim

**Входы:** AL-138 conjecture/theorem candidate; AL-215 PhysicalClaim or theory-bound law candidate; AL-137 hypothesis; AL-133 invariant candidate; AL-520 synthesis dossier.

**Операции:** Pin exact candidate ID/revision, source owners, statement, intended meaning, discovery episode and downstream question. Classify theorem, empirical regularity, phenomenological equation, constitutive relation, mechanistic hypothesis or physical-law proposal. Keep unresolved classifications unresolved.

**Выход:** LawClaimAssuranceCase with immutable identity and claim class.

**Отказ/ограничение:** A formula without semantics or provenance is not a law claim. Conflicting definitions remain separate.

**Критерий проверки:** Reviewer can identify exactly what is claimed and what kind of evidence could support it.

### AL152.02 — Freeze theory, model and empirical scope

**Входы:** AL-138 formal context; AL-215 TheoryRecord/PhysicalClaim; AL-137 inquiry protocol; AL-566 EvidenceAssessmentCase.

**Операции:** Pin formal theory, axioms, definitions, inference rules, state variables, observables, scale, domain, boundary/initial conditions, parameter regime, environment, instruments, sampling and validity interval. Separate formal assumptions from empirical premises and idealizations.

**Выход:** Versioned LawScopeAndAssumptionLedger.

**Отказ/ограничение:** Missing scope, hidden assumptions or unbounded quantifiers produce SCOPE_UNRESOLVED; no universal scope is inferred.

**Критерий проверки:** All proof and empirical results refer to the same explicit claim scope.

### AL152.03 — Construct a typed mathematical statement

**Входы:** AL-138 mathematical object ontology and formal language; AL-215 quantity/dimension ontology; AL-553 Typed Algorithm IR where computation is relevant.

**Операции:** Normalize the candidate into typed predicates, equations, relations or transition constraints. Bind variable domains, units, dimensions, quantifiers, function spaces, differentiability/regularity assumptions, stochastic semantics and observable projection. Preserve original source notation and reversible mapping.

**Выход:** TypedLawStatement with source-to-formal mapping.

**Отказ/ограничение:** Syntactic parse or dimensional consistency alone does not establish semantic well-formedness or truth.

**Критерий проверки:** An independent formalizer can reconstruct the intended statement without guessing implicit types or quantifiers.

### AL152.04 — Separate formal theorem obligations from empirical obligations

**Входы:** AL-138 proof obligations, proof kernel and theory consistency; AL-566 evidence appraisal; AL-215 PhysicalClaim.

**Операции:** Decompose the claim into (a) theorem relative to axioms, (b) correctness of mapping from theory to observables, (c) empirical fit/support, (d) causal/mechanistic interpretation, where claimed. Bind each obligation to its canonical owner and evidence class. Explicitly record when an implication is invalid or absent.

**Выход:** Orthogonal FormalStatus × EmpiricalStatus × ModelCorrespondence matrix.

**Отказ/ограничение:** A proof from axioms does not validate the axioms in nature. Data fit does not prove a theorem or mechanism. UNKNOWN stays independent in each dimension.

**Критерий проверки:** No one-dimensional confidence label hides an unsupported bridge.

### AL152.05 — Specify transformation family and invariance relation

**Входы:** AL-138-21 invariant discovery; AL-133 invariant candidates; AL-215 symmetries; AL-513 representation correspondence.

**Операции:** Declare transformations, parameter domains, composition, inverse and action on states, parameters, equations, solutions, measures and observables. Distinguish coordinate changes, gauge/redundancy transformations, physical symmetries and environmental interventions. State exact or approximate preservation relation.

**Выход:** TransformationAndInvarianceContract.

**Отказ/ограничение:** A named symmetry or visual similarity without a well-defined action is not an invariance result.

**Критерий проверки:** The exact object and relation required to remain invariant are unambiguous.

### AL152.06 — Check group/action and structural prerequisites

**Входы:** AL-138 formal proof and algebraic structures; AL-215 symmetry ontology; AL-530 typed semantics.

**Операции:** Check closure, identity, inverse, composition and action laws where group structure is claimed. If transformations form only a monoid, semigroup, partial action or family of perturbations, name that weaker structure. Identify singularities, boundary restrictions, broken symmetry and local charts.

**Выход:** TransformationStructureAssessment and proof obligations.

**Отказ/ограничение:** Do not upgrade a transformation family to a group if inverse or closure fails. Restricted-domain failures remain visible.

**Критерий проверки:** The claimed symmetry structure is mathematically valid within its declared domain.

### AL152.07 — Evaluate conservation against the exact dynamics

**Входы:** AL-215 dynamic law and conservation claims; AL-138 invariant theorem discovery; AL-135 causal dynamics; AL-202 equation models.

**Операции:** For continuous dynamics, state the candidate Q(x,t), evolution equation and conditions under which dQ/dt=0 or a balance law holds. For discrete dynamics, state Q(T(x))=Q(x) or the exact balance update. Include source/sink terms, boundary flux, constraints, regularity and open-system exchanges. Distinguish exact, approximate and statistical conservation.

**Выход:** ConservationObligationDossier.

**Отказ/ограничение:** A constant observed trace is not proof of conservation. A symmetry-to-conservation inference requires the precise theorem and assumptions.

**Критерий проверки:** The preservation relation follows from the pinned dynamics or remains an empirical candidate.

### AL152.08 — Audit dimensional, parameter and observable correspondence

**Входы:** AL-215 dimension ontology and Π groups; AL-210 measurement validity; AL-566 statistical appraisal; AL-513 representation mapping.

**Операции:** Verify units, dimensions, coordinate frames, dimensionless groups, parameter identifiability, measurement operators and observable mapping. Assess whether the model predicts the actual measured quantity or a latent/theoretical proxy. Record calibration, resolution and systematic uncertainty.

**Выход:** DimensionalAndObservableCorrespondenceReceipt.

**Отказ/ограничение:** Dimensional consistency is a filter, not proof. Unidentifiable parameters or unvalidated observables block stronger interpretation.

**Критерий проверки:** Every compared quantity has a valid semantic and measurement correspondence.

### AL152.09 — Appraise empirical regularity and search multiplicity

**Входы:** AL-137 equation discovery/statistical protocol; AL-566 evidence evaluation; AL-520 dependence-aware synthesis; AL-589 inquiry.

**Операции:** Freeze discovery/holdout/confirmation partitions; quantify uncertainty; account for multiple hypothesis search and selection; test residual structure, heteroscedasticity, autocorrelation, censoring, missingness and distribution shift. Preserve negative results and failed replications. Avoid reusing discovery data as independent confirmation.

**Выход:** EmpiricalLawEvidenceAssessment.

**Отказ/ограничение:** Fit on discovery data alone yields CANDIDATE_ONLY. Unaccounted search multiplicity or dependence blocks confirmatory status.

**Критерий проверки:** Evidence strength is conditional on declared sampling and analysis procedures.

### AL152.10 — Compare rival laws and model misspecification

**Входы:** AL-137 competing hypotheses; AL-138 theory exploration; AL-215 competing theories; AL-520 synthesis.

**Операции:** Compare alternative equations, mechanisms, parameterizations and null models using preregistered criteria, predictive checks and domain-relevant observables. Inspect structured residuals, omitted variables, regime changes and identifiability. Preserve observationally equivalent alternatives when data cannot distinguish them.

**Выход:** RivalLawComparisonDossier.

**Отказ/ограничение:** A best fit among tested candidates is not necessarily true or unique. Unsearched alternatives remain an explicit limitation.

**Критерий проверки:** The selected claim is not privileged merely because it wins a restricted search.

### AL152.11 — Generate discriminating consequences and falsification conditions

**Входы:** AL-137 predictions and experiments; AL-123/565 active experiment selection; AL-138 counterexample search; AL-566 replication.

**Операции:** Derive consequences that differ across rival laws; identify boundary and extreme cases; quantify expected measurement resolution and statistical power; define conditions that would refute or narrow the claim. Separate in-silico consequences from physical observations and interventions.

**Выход:** DiscriminatingPredictionAndFalsificationPlan.

**Отказ/ограничение:** No experiment is executed by this profile. A non-discriminating test cannot be reported as validation.

**Критерий проверки:** A reviewer can identify an observation that would count against the claim.

### AL152.12 — Assess robustness, replication and transfer

**Входы:** AL-566 replication and evidence certification; AL-531 transfer; AL-133 generalization; AL-215 cross-regime validity.

**Операции:** Assess independent data, instruments, operators, analysis implementations, coordinate systems, parameter regimes and target domains. Transfer formal results only through a structure-preserving interpretation; transfer empirical support only with target-domain evidence. Preserve negative transfer.

**Выход:** RobustnessReplicationAndTransferAssessment.

**Отказ/ограничение:** Repeated analyses of one dataset are not independent replications. Structural analogy does not transfer empirical truth.

**Критерий проверки:** Each supported domain/regime has its own explicit evidence and mapping.

### AL152.13 — Reconstruct provenance and owner-native dispositions

**Входы:** AL-130 trace/provenance; AL-144 computation causality; AL-520 evidence dependencies; AL-566 certification; AL-150 lifecycle continuity.

**Операции:** Bind each clause to source, transformation, formal derivation, dataset, measurement, analysis version, reviewer, proof receipt and dependent claims. Route theorem status to AL-138, physical-law semantics to AL-215, scientific evidence to AL-566/520, and discovery lifecycle to AL-137/589. Keep owner decisions exact-version and directional.

**Выход:** LawClaimEvidenceLineageAndOwnerHandoff.

**Отказ/ограничение:** Missing or stale receipts remain OPEN/UNKNOWN. AL-152 does not decide on behalf of canonical owners.

**Критерий проверки:** An independent reviewer can reconstruct every bridge from observation and theory to the bounded claim.

### AL152.14 — Evaluate claim maturity and invalidate affected descendants

**Входы:** AL-138 theorem promotion; AL-215 physical claim lifecycle; AL-566 knowledge certification; AL-510 World Model change reconciliation; AL-588/635 governed learning.

**Операции:** Produce a multidimensional status vector and bounded explanation. On changed axioms, definitions, mappings, transformations, data, instruments, calibration or model scope, identify only dependent descendants and request owner-native reassessment. Keep proposal, theorem proof, empirical support, scientific acceptance, memory promotion and action authority separate.

**Выход:** LawClaimAssuranceAssessment with dependency-closed invalidation request.

**Отказ/ограничение:** No direct canonical status mutation, scientific-memory write, World Model update, skill promotion or authorization.

**Критерий проверки:** Every downstream consumer can see exactly which claim dimensions are established, unknown, contradicted or stale.

## 6. Нормативные инварианты

Определено **90 инвариантов в 9 группах**.

- **AL152-INV-001 (claim-identity-and-classification):** Every law claim binds an immutable candidate identity and revision.
- **AL152-INV-002 (claim-identity-and-classification):** A law claim declares whether it is a formal theorem, empirical regularity, phenomenological relation, constitutive law, mechanistic claim or physical-law proposal.
- **AL152-INV-003 (claim-identity-and-classification):** A theorem is always relative to an explicit formal theory and inference rules.
- **AL152-INV-004 (claim-identity-and-classification):** An empirical regularity is not silently promoted to a universal law.
- **AL152-INV-005 (claim-identity-and-classification):** A fitted equation is not by itself a causal mechanism.
- **AL152-INV-006 (claim-identity-and-classification):** A law claim states whether it concerns states, transitions, trajectories, distributions or observables.
- **AL152-INV-007 (claim-identity-and-classification):** Mathematical truth and empirical adequacy are independent assessment dimensions.
- **AL152-INV-008 (claim-identity-and-classification):** A claim's novelty is distinct from its validity.
- **AL152-INV-009 (claim-identity-and-classification):** Competing formulations remain separately addressable until equivalence is established.
- **AL152-INV-010 (claim-identity-and-classification):** Unresolved classification remains explicit and blocks stronger downstream claims.
- **AL152-INV-011 (scope-and-assumptions):** Every claim binds its domain, scale, boundary conditions and validity interval.
- **AL152-INV-012 (scope-and-assumptions):** All quantified variables and their domains are explicit.
- **AL152-INV-013 (scope-and-assumptions):** Initial and boundary conditions are separate from governing laws.
- **AL152-INV-014 (scope-and-assumptions):** Assumptions are typed as axioms, definitions, idealizations, measurement assumptions or empirical premises.
- **AL152-INV-015 (scope-and-assumptions):** Hidden variables and unmeasured state components remain explicit unknowns.
- **AL152-INV-016 (scope-and-assumptions):** Regime changes and phase boundaries are part of scope where relevant.
- **AL152-INV-017 (scope-and-assumptions):** Extrapolation beyond observed conditions is separately labeled.
- **AL152-INV-018 (scope-and-assumptions):** Unit systems, coordinate frames and reference conventions are versioned.
- **AL152-INV-019 (scope-and-assumptions):** Every exception narrows the claim or triggers a competing model; it is never silently discarded.
- **AL152-INV-020 (scope-and-assumptions):** Missing scope information cannot be supplied by a default universal quantifier.
- **AL152-INV-021 (formal-structure-and-derivation):** Formal statements preserve exact logical quantifiers and modality.
- **AL152-INV-022 (formal-structure-and-derivation):** Definitions are distinguished from axioms and derived lemmas.
- **AL152-INV-023 (formal-structure-and-derivation):** Every formal derivation binds the exact axiom and rule revisions.
- **AL152-INV-024 (formal-structure-and-derivation):** Proof-kernel acceptance is distinct from correctness of empirical premises.
- **AL152-INV-025 (formal-structure-and-derivation):** Consistency, independence and satisfiability are distinct outcomes.
- **AL152-INV-026 (formal-structure-and-derivation):** An unproved conjecture remains a conjecture regardless of numerical fit.
- **AL152-INV-027 (formal-structure-and-derivation):** Finite model checking is bounded by the enumerated model class and size.
- **AL152-INV-028 (formal-structure-and-derivation):** Solver timeout or UNKNOWN is not a proof or a refutation.
- **AL152-INV-029 (formal-structure-and-derivation):** Derived claims retain complete dependency closure.
- **AL152-INV-030 (formal-structure-and-derivation):** An inconsistent premise set cannot support unrestricted classical conclusions without explicit inconsistency handling.
- **AL152-INV-031 (transformation-and-invariance):** Every invariance claim declares the transformation set and its admissible parameterization.
- **AL152-INV-032 (transformation-and-invariance):** Transformations have typed domains, codomains and composition rules.
- **AL152-INV-033 (transformation-and-invariance):** A group action is claimed only when identity, closure and inverse obligations are satisfied.
- **AL152-INV-034 (transformation-and-invariance):** Coordinate re-description is distinguished from a physical transformation of the system.
- **AL152-INV-035 (transformation-and-invariance):** Object, equation, solution, measure and observable invariance are separately typed.
- **AL152-INV-036 (transformation-and-invariance):** Invariance is checked against the exact transformed object and comparison relation.
- **AL152-INV-037 (transformation-and-invariance):** Approximate invariance includes a tolerance model and uncertainty budget.
- **AL152-INV-038 (transformation-and-invariance):** Symmetry breaking and regime-dependent symmetry are retained as scoped conditions.
- **AL152-INV-039 (transformation-and-invariance):** An invariant candidate is not a conservation law without a dynamic preservation obligation.
- **AL152-INV-040 (transformation-and-invariance):** Failure under one transformation is preserved as a counterexample to the declared invariance scope.
- **AL152-INV-041 (conservation-and-dynamics):** A conserved quantity is defined as a typed state function or observable.
- **AL152-INV-042 (conservation-and-dynamics):** The state-transition or evolution law is pinned to an exact model revision.
- **AL152-INV-043 (conservation-and-dynamics):** Continuous-time conservation states the derivative or balance equation and its regularity assumptions.
- **AL152-INV-044 (conservation-and-dynamics):** Discrete-time conservation states the exact step-preservation relation.
- **AL152-INV-045 (conservation-and-dynamics):** Open-system fluxes and source/sink terms are not omitted from balance equations.
- **AL152-INV-046 (conservation-and-dynamics):** Boundary flux and exchange with the environment are represented explicitly.
- **AL152-INV-047 (conservation-and-dynamics):** Numerical drift is distinguished from mathematical non-conservation.
- **AL152-INV-048 (conservation-and-dynamics):** Symmetry-to-conservation inference states the theorem and all applicability conditions.
- **AL152-INV-049 (conservation-and-dynamics):** Observed near-constancy is not promoted to exact conservation.
- **AL152-INV-050 (conservation-and-dynamics):** Conservation is scoped to the modeled variables, domain and regime.
- **AL152-INV-051 (empirical-and-statistical-evidence):** Every empirical dataset has provenance, acquisition procedure and immutable revision.
- **AL152-INV-052 (empirical-and-statistical-evidence):** Measurement uncertainty and systematic error are represented separately.
- **AL152-INV-053 (empirical-and-statistical-evidence):** Training, discovery, tuning and confirmatory datasets are distinguished.
- **AL152-INV-054 (empirical-and-statistical-evidence):** Repeated measurements from one source are not counted as independent replications.
- **AL152-INV-055 (empirical-and-statistical-evidence):** Search multiplicity and selection effects are accounted for in the declared statistical procedure.
- **AL152-INV-056 (empirical-and-statistical-evidence):** Model residuals are examined for structured misspecification, not only aggregate fit.
- **AL152-INV-057 (empirical-and-statistical-evidence):** Out-of-distribution performance is not inferred from in-distribution fit.
- **AL152-INV-058 (empirical-and-statistical-evidence):** Missing, censored and excluded observations are reported with reasons.
- **AL152-INV-059 (empirical-and-statistical-evidence):** Negative results and failed replications remain in the evidence dossier.
- **AL152-INV-060 (empirical-and-statistical-evidence):** Empirical support is conditional on instruments, calibration, sampling and analysis protocol.
- **AL152-INV-061 (dimensional-and-model-correspondence):** Every physical quantity has a semantic type, dimension and unit.
- **AL152-INV-062 (dimensional-and-model-correspondence):** Dimensional consistency is necessary where applicable but is not sufficient to establish a law.
- **AL152-INV-063 (dimensional-and-model-correspondence):** Dimensionless groups state the variables and dimensional basis used to derive them.
- **AL152-INV-064 (dimensional-and-model-correspondence):** Parameter identifiability is distinguished from numerical fit quality.
- **AL152-INV-065 (dimensional-and-model-correspondence):** Alternative models are compared under a common observable contract where possible.
- **AL152-INV-066 (dimensional-and-model-correspondence):** Model discrepancy is distinguished from measurement noise.
- **AL152-INV-067 (dimensional-and-model-correspondence):** Coarse-graining and effective parameters state their scale and closure assumptions.
- **AL152-INV-068 (dimensional-and-model-correspondence):** Mapping from theoretical variables to measured observables is explicit and versioned.
- **AL152-INV-069 (dimensional-and-model-correspondence):** Unobserved theoretical entities are not treated as directly measured quantities.
- **AL152-INV-070 (dimensional-and-model-correspondence):** Changing model structure invalidates only the dependent correspondence claims, with dependencies preserved.
- **AL152-INV-071 (falsification-and-robustness):** Every empirical law claim has at least one potential falsifying observation or condition.
- **AL152-INV-072 (falsification-and-robustness):** Counterexamples retain raw source, context and exact claim revision.
- **AL152-INV-073 (falsification-and-robustness):** Counterexample minimization preserves the failure predicate and scope.
- **AL152-INV-074 (falsification-and-robustness):** Robustness is tested across admissible coordinate systems, parameter regions and model variants.
- **AL152-INV-075 (falsification-and-robustness):** Perturbation sensitivity is not conflated with structural invariance.
- **AL152-INV-076 (falsification-and-robustness):** Alternative explanations and confounders are recorded before promotion.
- **AL152-INV-077 (falsification-and-robustness):** Absence of detected violation is bounded by test power and coverage.
- **AL152-INV-078 (falsification-and-robustness):** Replication independence is assessed at data, instrument, operator and analysis levels.
- **AL152-INV-079 (falsification-and-robustness):** Post-hoc scope narrowing is recorded as a new claim revision.
- **AL152-INV-080 (falsification-and-robustness):** Failed falsification attempts do not count as positive proof.
- **AL152-INV-081 (cross-domain-transfer-and-governance):** Cross-domain transfer names the source and target theories and exact mapping.
- **AL152-INV-082 (cross-domain-transfer-and-governance):** Structural analogy is distinct from preservation of law semantics.
- **AL152-INV-083 (cross-domain-transfer-and-governance):** Transfer requires preservation of relevant operations, relations, units and observables.
- **AL152-INV-084 (cross-domain-transfer-and-governance):** A theorem transfer requires an explicit interpretation or structure-preserving map.
- **AL152-INV-085 (cross-domain-transfer-and-governance):** Empirical transfer requires target-domain evidence and cannot inherit source-domain confirmation.
- **AL152-INV-086 (cross-domain-transfer-and-governance):** Each owner retains authority over its canonical artifacts and lifecycle.
- **AL152-INV-087 (cross-domain-transfer-and-governance):** Formal proof, empirical support, scientific acceptance and action authorization remain separate.
- **AL152-INV-088 (cross-domain-transfer-and-governance):** Changed axioms, mappings, data or instruments invalidate dependent assessments.
- **AL152-INV-089 (cross-domain-transfer-and-governance):** Candidate promotion requires exact owner dispositions and immutable lineage.
- **AL152-INV-090 (cross-domain-transfer-and-governance):** No AL-152 output directly mutates a theorem library, physical-law ontology, scientific memory or World Model.

## 7. Read-only projections

1. **LawClaimIdentityAndClassView.**
2. **LawScopeAndAssumptionClosureView.**
3. **TypedLawStatementView.**
4. **FormalVersusEmpiricalStatusMatrix.**
5. **TransformationFamilyAndActionView.**
6. **SymmetryStructureProofView.**
7. **ConservationAndDynamicsObligationView.**
8. **DimensionalAndObservableCorrespondenceView.**
9. **EmpiricalEvidenceAndMultiplicityView.**
10. **RivalLawAndMisspecificationView.**
11. **FalsificationAndDiscriminatingPredictionView.**
12. **ReplicationAndTransferEnvelopeView.**
13. **ProofAndEvidenceDependencyLineageView.**
14. **CanonicalOwnerDispositionView.**
15. **MultidimensionalLawMaturityView.**
16. **DependentClaimInvalidationView.**
17. **CounterexampleAndExceptionRegisterView.**
18. **BoundedLawExplanationView.**

Проекции строятся только из точных owner-native artifacts. Они не являются самостоятельными источниками истины или отдельными реестрами.

## 8. Жизненный цикл и допустимые результаты

Возможные результаты:
- `CLAIM_UNCLASSIFIED`
- `CLAIM_CLASSIFIED_WITHIN_SCOPE`
- `SCOPE_UNRESOLVED`
- `FORMAL_STATEMENT_TYPED`
- `FORMAL_OBLIGATION_OPEN`
- `THEOREM_PROVED_IN_DECLARED_THEORY`
- `THEOREM_REFUTED_IN_DECLARED_THEORY`
- `FORMAL_STATUS_UNKNOWN`
- `INVARIANCE_CANDIDATE`
- `INVARIANCE_SUPPORTED_WITHIN_SCOPE`
- `INVARIANCE_REFUTED_WITHIN_SCOPE`
- `CONSERVATION_CANDIDATE`
- `CONSERVATION_SUPPORTED_WITHIN_MODEL`
- `EMPIRICALLY_SUPPORTED_WITHIN_REGIME`
- `EMPIRICALLY_NOT_SUPPORTED`
- `MODEL_CORRESPONDENCE_OPEN`
- `REPLICATION_PENDING`
- `TRANSFER_NOT_ESTABLISHED`
- `OWNER_REVIEW_PENDING`
- `STALE`
- `CONFLICTED`
- `UNKNOWN`
- `NOT_RUN`

Эти статусы не задают линейную лестницу. Например, теорема может быть доказана в формальной модели при неподтверждённой эмпирической адекватности; эмпирическая закономерность может быть устойчивой, но пока не иметь формального объяснения.

## 9. Пример: предполагаемый закон сохранения

Наблюдается почти постоянная величина (Q) в серии измерений. AL-152 не должен немедленно заключать, что (Q) — закон сохранения.

Требуются отдельные вопросы:
1. Определено ли (Q) как функция состояния или наблюдаемая величина?
2. Какова точная динамика системы?
3. Замкнута ли система, или есть потоки через границу?
4. Какие переменные не наблюдаются?
5. Не является ли постоянство следствием узкого диапазона параметров?
6. Какова измерительная погрешность и систематический дрейф?
7. Сохраняется ли (Q) в математической модели?
8. Какие преобразования/симметрии предполагаются?
9. Есть ли теорема, связывающая эти симметрии с conservation relation, и выполнены ли её предпосылки?
10. Какие наблюдения опровергли бы закон?
11. Подтверждено ли сохранение независимыми данными и в других допустимых режимах?

Возможны разные корректные результаты: exact theorem in a model; approximate empirical regularity; open-system balance law; restricted-regime invariant; measurement artifact; unresolved candidate. Они не должны объединяться в один ярлык.

## 10. Фальсификация, ошибки и восстановление

Контрпримеры сохраняются с исходными данными, exact claim revision, условиями и воспроизводимым failure predicate. Минимизация не может менять сам смысл нарушения.

При обнаружении расхождения локализуется уровень:
- statement/quantifier/definition;
- formal axiom or derivation;
- transformation/action structure;
- dynamic model or boundary flux;
- dimensional/measurement correspondence;
- statistical procedure/search multiplicity;
- model misspecification;
- domain/scale transfer;
- source dependence or replication;
- stale owner receipt.

Исправление формулировки не переписывает старую историю: создаётся новая версия с явным изменением scope, предпосылок или семантики. Зависимые результаты инвалидируются только в пределах реальных зависимостей.

## 11. Handoff и governance

AL-152 формирует read-only dossier и направляет его:
- AL-138 — формальная формулировка, доказательство, контрпример, consistency/independence;
- AL-215 — PhysicalClaim, теория, симметрия, conservation, размерность и режимы;
- AL-137 — гипотеза, предсказание, эксперимент и пересмотр;
- AL-566 — независимость, репликация, качество свидетельств и сертификация;
- AL-520 — зависимость и синтез результатов;
- AL-589 — исследовательский цикл;
- AL-510 — предложение согласованного изменения World Model.

AL-152 не устанавливает каноническую истинность и не повышает статус знаний. Формальная доказанность, эмпирическая поддержка, принятие научным владельцем и разрешение на действие остаются разными решениями.

## 12. Validation plan

Companion: `docs/experiments/152_AL152_LAW_CLAIM_CORRESPONDENCE_VALIDATION_PLAN.md`.

**72 prospective scenarios LCA-001…LCA-072**, all `NOT_STARTED`, across nine groups: claim identity/classification, scope/assumptions, formal derivation, transformation/invariance, conservation/dynamics, empirical/statistical evidence, dimensional/model correspondence, falsification/robustness, cross-domain transfer/governance.

## 13. Research basis and limits

- Schmidt & Lipson, *Distilling Free-Form Natural Laws from Experimental Data* (Science, 2009): symbolic discovery can search functional forms, but conservation/invariant discovery is a distinct problem and trivial relations must be excluded. https://pdodds.w3.uvm.edu/files/papers/others/2009/schmidt2009a.pdf
- Cornelio et al., *AI Descartes: Combining Data and Theory for Derivable Scientific Discovery* (Nature Communications, 2023): formal background axioms and experimental data can constrain symbolic candidate laws; empirical fit alone leaves many scientifically implausible candidates. https://www.nature.com/articles/s41467-023-37236-y
- *AI Hilbert: Evolving scientific discovery by unifying data and background knowledge* (Nature Communications, 2024): demonstrates formal derivation certificates in a bounded polynomial setting; such guarantees depend on the stated theory and certificate assumptions. https://www.nature.com/articles/s41467-024-50074-w
- *Discovering physical laws with parallel symbolic enumeration* (Nature Computational Science, 2025): addresses combinatorial search over symbolic expressions and scalable candidate discovery; candidate search still needs scope and verification. https://www.nature.com/articles/s43588-025-00904-8
- *Data-driven progressive discovery of physical laws* (Physical Review Research, 2026): motivates progressive construction of law candidates from semantically meaningful intermediate units; the approach does not remove the need for independent scope, evidence and model checks. https://journals.aps.org/prresearch/abstract/10.1103/f2kp-pp4q

These works motivate data/theory integration, symbolic candidate search, conservation-law discovery and formal certificates in specified mathematical settings. They do not prove IThink's implementation, the truth of any candidate law, universal transfer, or general autonomous scientific discovery.

## 14. Maturity and prohibited claims

L1 documentary assurance only. No theorem prover, proof kernel, symbolic regression engine, conservation detector, symmetry engine, physical simulator, statistical analysis runtime, law registry, evidence database or World Model mutation is implemented by this profile. No law is discovered, proven, empirically validated or certified merely by writing this specification.

All 72 scenarios remain `NOT_STARTED`. No tests, CI, GitHub Actions, builds, database writes, migrations, experiments, interventions, physical actions, law promotion, theorem-library mutation, memory/World Model mutation, permission changes, deployments or consequential actions were performed or authorized.
