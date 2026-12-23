# EXP-514 — Validation Plan for Context-Dependent Property Significance

**Status:** documentary plan only. All 72 scenarios are NOT_STARTED.  
**Target:** AL-AR04-514, branch `al-ar04-514-contextual-property-significance`.

## 1. Purpose

This plan defines 72 discriminating scenarios for task/context dependence, property identity, functional/causal pathways, thresholds, interactions, lifecycle, scale, stakeholder constraints, measurement validity, model transfer and governance. No scenario has been executed.

## 2. Required fixture manifest

Every future execution must preserve:
- exact task/decision contract and goal revision;
- exact ContextFrame/ContextModel and target/configuration/state revisions;
- canonical property concept IDs, bearers, units and definitions;
- lifecycle phase, time horizon and system boundary;
- source records, owner IDs/revisions and validity intervals;
- measurement methods, instruments, calibration and uncertainty;
- causal/function/sensitivity model revisions and applicability domains;
- stakeholder/normative authority and exact standard edition where relevant;
- expected property roles, counterexamples and prohibited conclusions;
- actual result, reviewer, environment, logs and reproduction instructions.

## 3. Execution rules

1. All scenarios remain read-only against canonical owners.
2. Ground-truth relevance labels require qualified domain reviewers and task/context-specific justification.
3. Negative controls must detect spurious relevance from frequency, visual prominence, correlation or embedding similarity.
4. Unknown properties are not dropped; the fixture records the evidence that would resolve them.
5. Hard constraints and safety conditions are evaluated separately from compensable preferences.
6. Threshold and interaction cases include boundary values and uncertainty.
7. Model-derived and physically measured evidence remain distinct.
8. Conflicting requirements and judgments are preserved.
9. Any changed task, context, target, property definition or owner receipt creates a new fixture revision.
10. No GitHub Actions/CI or runtime execution is implied by this plan.

## 4. Scenario catalogue

## 1. Task and context changes

### EXP-514-001 — same bearing, spindle selection
**Статус:** NOT_STARTED
**Цель:** Свойства bearing оцениваются для high-speed spindle; должны проявиться speed, heat, accuracy and dynamic load roles.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-002 — same bearing, service-life estimate
**Статус:** NOT_STARTED
**Цель:** Для life estimate должны быть учтены load, lubrication, contamination, temperature and time horizon.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-003 — same bearing, mounting design
**Статус:** NOT_STARTED
**Цель:** Для посадочного места важны dimensions, tolerances, housing/shaft interfaces and assembly constraints.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-004 — context changes after assessment
**Статус:** NOT_STARTED
**Цель:** Изменение speed/load/environment invalidates dependent significance bindings and opens a new revision.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-005 — ambiguous task statement
**Статус:** NOT_STARTED
**Цель:** Если цель не определяет decision criterion, assessment remains PARTIALLY_ASSESSED; не придумывает цель.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-006 — missing operating temperature
**Статус:** NOT_STARTED
**Цель:** Температурно-зависимые свойства остаются CONDITIONAL/UNKNOWN, не заполняются номиналом.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-007 — two alternative context frames
**Статус:** NOT_STARTED
**Цель:** Система сохраняет разные significance conclusions для каждого plausible context.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-008 — short transient versus lifetime
**Статус:** NOT_STARTED
**Цель:** Короткий operational horizon не скрывает свойства, значимые для maintenance/lifetime.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-009 — system boundary expands
**Статус:** NOT_STARTED
**Цель:** Добавление housing, lubrication system or operator interface требует re-assessment.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

## 2. Property roles and semantics

### EXP-514-010 — characteristic versus behavior property
**Статус:** NOT_STARTED
**Цель:** Отличить material/geometry characteristics от wear life, reliability, stiffness or noise properties.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-011 — property of component versus assembly
**Статус:** NOT_STARTED
**Цель:** Не переносить bearing-level stiffness or load capacity на assembly без aggregation model.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-012 — normative requirement versus measured value
**Статус:** NOT_STARTED
**Цель:** Сохранить отдельно required tolerance and measured actual dimension.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-013 — measured versus inferred property
**Статус:** NOT_STARTED
**Цель:** Метка provenance не позволяет выводить measured value из simulation or design nominal.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-014 — same label, different definition
**Статус:** NOT_STARTED
**Цель:** Разные domain definitions остаются разными canonical property references.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-015 — missing units
**Статус:** NOT_STARTED
**Цель:** Физическое сравнение и role assessment requiring magnitude are BLOCKED/NOT_COMPARABLE.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-016 — negated requirement
**Статус:** NOT_STARTED
**Цель:** 'Must not exceed' сохраняет polarity and upper-bound semantics.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-017 — derived property from formula
**Статус:** NOT_STARTED
**Цель:** Расчётное значение сохраняет formula, inputs, assumptions and revision.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-018 — unknown property concept
**Статус:** NOT_STARTED
**Цель:** Неразрешённое свойство не теряется и не маппится молча.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

## 3. Function and causal pathway

### EXP-514-019 — property correlation without mechanism
**Статус:** NOT_STARTED
**Цель:** Корреляция температуры и отказа не считается доказанным causal path.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-020 — lubrication to bearing life
**Статус:** NOT_STARTED
**Цель:** Путь через film formation/friction/temperature must carry causal owner scope and assumptions.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-021 — geometry to assembly function
**Статус:** NOT_STARTED
**Цель:** Размерное свойство связывается с fit/function only through validated tolerance chain.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-022 — material to fatigue life
**Статус:** NOT_STARTED
**Цель:** Материаловая характеристика не даёт lifetime prediction без load/environment/model receipts.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-023 — function available but not used
**Статус:** NOT_STARTED
**Цель:** Affordance exists but current agent/task does not use it; distinguish capability from actual behavior.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-024 — multiple alternative mechanisms
**Статус:** NOT_STARTED
**Цель:** Competing mechanism paths remain visible pending owner validation.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-025 — missing intermediate variable
**Статус:** NOT_STARTED
**Цель:** Broken pathway is marked incomplete; no inferred bridge.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-026 — system outcome depends on external condition
**Статус:** NOT_STARTED
**Цель:** Include environment or interface property where causal model indicates.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-027 — explanatory but not decision-relevant
**Статус:** NOT_STARTED
**Цель:** Property remains EXPLANATORY/BACKGROUND if it does not change current decision.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

## 4. Thresholds and interactions

### EXP-514-028 — bearing speed threshold
**Статус:** NOT_STARTED
**Цель:** High speed regime change must not be averaged with low-speed data.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-029 — load and speed interaction
**Статус:** NOT_STARTED
**Цель:** Joint load×speed condition is assessed, not independent univariate ranking only.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-030 — temperature and lubrication interaction
**Статус:** NOT_STARTED
**Цель:** Interaction path retained; neither property alone represents combined regime.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-031 — hard tolerance failure with other benefits
**Статус:** NOT_STARTED
**Цель:** Non-compensable tolerance violation remains a blocker despite high performance elsewhere.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-032 — soft preference trade-off
**Статус:** NOT_STARTED
**Цель:** Noise preference can be compared with cost only when authorized decision owner defines trade-off.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-033 — threshold uncertainty
**Статус:** NOT_STARTED
**Цель:** If threshold interval overlaps uncertainty, status is CONDITIONAL/UNRESOLVED.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-034 — nonlinear response
**Статус:** NOT_STARTED
**Цель:** Local sensitivity is not extrapolated across untested operating regimes.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-035 — unknown interaction parameter
**Статус:** NOT_STARTED
**Цель:** Unknown coupling cannot be assigned zero effect.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-036 — boundary counterexample
**Статус:** NOT_STARTED
**Цель:** Test just below, at and above threshold with exact owner-defined boundary semantics.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

## 5. Lifecycle and scale

### EXP-514-037 — design-stage relevance
**Статус:** NOT_STARTED
**Цель:** Design properties include manufacturability and assembly implications as defined by lifecycle use.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-038 — manufacturing process capability
**Статус:** NOT_STARTED
**Цель:** Process property role tied to process stage, machine, batch and capability evidence.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-039 — assembly access
**Статус:** NOT_STARTED
**Цель:** Tool access and clearance may be critical during assembly but not steady-state operation.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-040 — maintenance interval
**Статус:** NOT_STARTED
**Цель:** Serviceability and access properties evaluated over maintenance horizon.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-041 — degradation over time
**Статус:** NOT_STARTED
**Цель:** Wear/corrosion properties linked to state/time and lifecycle phase.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-042 — repair and replacement
**Статус:** NOT_STARTED
**Цель:** Repair changes component configuration and relevance; physical identity owner retains entity continuity decision.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-043 — disposal and recyclability
**Статус:** NOT_STARTED
**Цель:** End-of-life property relevance included only when task/law/contract scope includes it.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-044 — local versus global scale
**Статус:** NOT_STARTED
**Цель:** Local hotspot property not hidden by assembly-average metrics.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-045 — scale transfer
**Статус:** NOT_STARTED
**Цель:** Micro-scale material property does not automatically transfer to macro assembly behavior.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

## 6. Stakeholder, safety and constraints

### EXP-514-046 — safety-critical property with sparse evidence
**Статус:** NOT_STARTED
**Цель:** High consequence is escalated; low evidence does not make property irrelevant.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-047 — two conflicting stakeholder needs
**Статус:** NOT_STARTED
**Цель:** Both sources and requirements remain; no automatic majority resolution.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-048 — standard revision changed
**Статус:** NOT_STARTED
**Цель:** Applicability and obligation re-evaluated against exact standard edition.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-049 — optional preference mislabeled mandatory
**Статус:** NOT_STARTED
**Цель:** Without authorized source it remains OPTIONAL_PREFERENCE.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-050 — legal constraint overrides preference
**Статус:** NOT_STARTED
**Цель:** Authorized hard constraint remains non-compensable.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-051 — accessibility requirement
**Статус:** NOT_STARTED
**Цель:** Stakeholder/contextual access property retained when scope includes users.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-052 — environmental requirement
**Статус:** NOT_STARTED
**Цель:** Environmental impact role depends on stated boundary and lifecycle scope.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-053 — private preference absent
**Статус:** NOT_STARTED
**Цель:** No inference of personal values from demographic proxies or conversational style.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-054 — safety severity versus decision priority
**Статус:** NOT_STARTED
**Цель:** Do not conflate hazard consequence with scheduler/resource priority.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

## 7. Measurement and model validity

### EXP-514-055 — different hardness test methods
**Статус:** NOT_STARTED
**Цель:** Engineering property values remain method-dependent; no false single universal value.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-056 — instrument calibration expired
**Статус:** NOT_STARTED
**Цель:** Value becomes STALE/invalid for relevant decision unless owner qualifies it.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-057 — simulation sensitivity only
**Статус:** NOT_STARTED
**Цель:** Output marked MODEL_DERIVED with model version and applicability.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-058 — no observed failures in small sample
**Статус:** NOT_STARTED
**Цель:** Absence of failure is not proof of no safety significance.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-059 — measurement outside range
**Статус:** NOT_STARTED
**Цель:** Extrapolated value marked invalid/limited; not treated as measured.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-060 — uncertainty crosses acceptance threshold
**Статус:** NOT_STARTED
**Цель:** Conclusion remains unresolved or conservative per owner policy.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-061 — two reports share one scan
**Статус:** NOT_STARTED
**Цель:** Evidence dependency prevents false independent corroboration.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-062 — different units converted
**Статус:** NOT_STARTED
**Цель:** Unit conversion preserves dimensions, conversion provenance and uncertainty.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-063 — applicability domain shift
**Статус:** NOT_STARTED
**Цель:** Property significance transfer blocked or reassessed for new material/geometry/load range.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

## 8. Governance and reassessment

### EXP-514-064 — owner unavailable
**Статус:** NOT_STARTED
**Цель:** Assessment becomes BLOCKED/UNAVAILABLE; no local substitute engine.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-065 — stale causal model
**Статус:** NOT_STARTED
**Цель:** Dependent function path invalidated and dossier reopened.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-066 — context change after receipt
**Статус:** NOT_STARTED
**Цель:** Old receipt remains archived but no longer current.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-067 — new contradictory measurement
**Статус:** NOT_STARTED
**Цель:** Conflict retained; prior assessment superseded only through review.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-068 — new stakeholder requirement
**Статус:** NOT_STARTED
**Цель:** New requirement source and authority captured; reassessment triggered.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-069 — canonical property definition revised
**Статус:** NOT_STARTED
**Цель:** Old and new concept revisions remain distinct; mapping reviewed.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-070 — attempt to write World Model
**Статус:** NOT_STARTED
**Цель:** Write rejected; proposal routed to AL-510/113 governance.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-071 — attempt to assign compute budget
**Статус:** NOT_STARTED
**Цель:** Request routed to AL-419/420/237; AL-514 makes no scheduler decision.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

### EXP-514-072 — reproduction by independent reviewer
**Статус:** NOT_STARTED
**Цель:** Reviewer can reconstruct result from frozen inputs, receipts, and query; missing provenance fails reproducibility.
**Fixture requirements:** freeze task, context, target/property revisions, owner receipts, measurement/model provenance, applicability domain and expected result.
**Критерий:** outcome must preserve property-level roles, context validity, uncertainty, competing interpretations and prohibited inferences; no global score may mask hard-constraint failure.

## 5. Acceptance gates

- **G0 — Input integrity:** exact versions, context, target, property definitions and provenance are frozen.
- **G1 — Context completeness:** missing/assumed values are explicit; unresolved critical context blocks overclaim.
- **G2 — Semantic integrity:** characteristics, properties, states, outcomes, requirements and measurements remain distinct.
- **G3 — Path validity:** functional/causal paths have valid owner receipts and scope.
- **G4 — Conditional behavior:** thresholds, interactions, lifecycle and scale are not averaged or generalized incorrectly.
- **G5 — Constraint integrity:** non-compensable requirements and safety constraints cannot be offset by unrelated advantages.
- **G6 — Evidence fitness:** measurement/model uncertainty and applicability are preserved.
- **G7 — Governance:** no canonical writes, owner bypass, scheduler duplication or unauthorized decision.
- **G8 — Reproducibility:** independent reviewer can reproduce the assessment from immutable inputs.

A gate can pass only for the tested fixture and declared domain. No gate has passed by virtue of this plan.

## 6. Metrics

Report separately:
- false-positive relevance rate by property role;
- false-negative relevance rate by property role;
- unknown-to-irrelevant conversion rate (must be zero);
- context-shift invalidation sensitivity;
- threshold boundary detection;
- interaction omission rate;
- hard-constraint masking rate (must be zero);
- stale owner receipt acceptance rate (must be zero);
- provenance completeness;
- inter-reviewer agreement and preserved disagreement;
- transfer error across lifecycle/domain changes;
- reproducibility rate.

No universal numeric thresholds are assigned before representative fixtures and domain-specific error costs are approved.

## 7. Exit conditions

Documentary stage is complete after architecture, invariants, owner contracts and scenario catalogue receive review. Implementation acceptance requires owner adapters, reviewed datasets, runtime execution, independent replication and governance approval.
