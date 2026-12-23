# EXP-258 — AL-346 Diagnostic-to-Inquiry Handoff Fidelity Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-346  
**Research:** 45  
**Scenario count:** 84 (T258-001–T258-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Проверить, сохраняет ли переход от диагностики AL-345 к scientific inquiry/experiment-design consumer:
- inquiry objective;
- canonical hypothesis/model identity and versions;
- complete candidate portfolio and open-world status;
- pairwise predictions and distinguishability domain;
- structural/practical identifiability distinctions;
- uncertainty, nuisance variables and assumptions;
- measurement model and context scope;
- feasibility, safety, authority and preregistration requirements;
- provenance and owner routing.

EXP-258 не проверяет истинность cause hypotheses, не выбирает эксперимент и не выполняет исследование.

## 2. Предусловия

1. Получить реальные owner-authored schemas/refs для AL-345, AL-096, AL-123, AL-228, AL-272-39 and AL-041.
2. Зафиксировать immutable source snapshots and consumer contract versions.
3. Подготовить exact canonical IDs, hypothesis relations and prediction records.
4. Подготовить parameter/nuisance domains, uncertainty, measurement model and applicability scopes.
5. Подготовить fixtures for open-world, model misspecification, practical non-identifiability, confounding and measurement noise.
6. Задать expected audit outcomes до выполнения.
7. Проверить generic owners AL-332/333/334/335 as external dependencies, not duplicate implementations.
8. Raw observations and canonical hypotheses are immutable.
9. Do not run GitHub Actions/CI during intermediate stages.

## 3. Общие критерии

- Objective continuity is explicit.
- Hypothesis identity is canonical and versioned.
- Candidate portfolio does not silently become closed-world.
- Predictions retain units, conditions, uncertainty and scope.
- Structural identifiability does not imply practical identifiability.
- Nuisance variables and confounders are preserved.
- Information gain does not imply causal identification.
- Observation is not intervention; simulation is not real-world execution.
- Safety/authority references are not permissions.
- Generic handoff/semantic/version contracts remain owned by AL-332/333/334/335.
- AL-346 is read-only and does not update canonical state.

## 4. Сценарии EXP-258

## Source identity, versions and objective continuity

### T258-001 — canonical AL-345 report ref present

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-002 — narrative-only handoff without source refs

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-003 — source model version differs from inquiry version

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-004 — owner unresolved

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-005 — consumer objective equals diagnostic objective

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-006 — consumer objective silently changes from cause discrimination to prediction

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-007 — multi-objective inquiry with separate criteria

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-008 — objective revision explicitly versioned

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-009 — source snapshot changes during audit

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-010 — stale source report

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-011 — provenance missing for cause hypothesis

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-012 — identical display names but different canonical IDs

**Setup:** собрать version-pinned synthetic fixture для «Source identity, versions and objective continuity»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

## Hypothesis portfolio and open-world semantics

### T258-013 — all source hypotheses preserved

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-014 — one candidate silently omitted

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-015 — overlapping hypotheses incorrectly marked exclusive

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-016 — jointly possible composite causes retained

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-017 — open-world status explicit

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-018 — candidate set claimed exhaustive without coverage

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-019 — unknown/other cause path retained

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-020 — model set contains all-current-models-inadequate possibility

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-021 — hypothesis version identity preserved

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-022 — candidate cause ref has no owner

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-023 — hypothesis superseded between source and consumer

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-024 — candidate pool changes with explicit inquiry revision

**Setup:** собрать version-pinned synthetic fixture для «Hypothesis portfolio and open-world semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

## Predictions, outcome spaces and distinguishability

### T258-025 — pairwise predictions preserved

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-026 — prediction units lost during mapping

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-027 — outcome space differs between consumers

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-028 — predictions differ only outside feasible parameter domain

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-029 — observationally equivalent hypotheses preserved

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-030 — discrimination claim without parameter domain

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-031 — different sampling windows create apparent separation

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-032 — prediction uncertainty dropped

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-033 — predictions overlap after measurement noise

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-034 — discriminability only in inaccessible regime

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-035 — prediction source trace missing

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-036 — multiple hypotheses share same predicted outcomes

**Setup:** собрать version-pinned synthetic fixture для «Predictions, outcome spaces and distinguishability»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

## Identifiability, uncertainty and nuisance variables

### T258-037 — structural identifiability status preserved

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-038 — structural identifiability incorrectly treated as practical

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-039 — practical identifiability limited by sample size

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-040 — parameter domains preserved

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-041 — parameter correlations dropped

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-042 — nuisance variables preserved

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-043 — latent confounder omitted

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-044 — selection mechanism omitted

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-045 — prior uncertainty lost

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-046 — uncertainty types collapsed into scalar

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-047 — measurement error changes practical identifiability

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-048 — identifiability unknown remains explicit

**Setup:** собрать version-pinned synthetic fixture для «Identifiability, uncertainty and nuisance variables»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

## Measurement, context and action semantics

### T258-049 — sensor calibration and resolution preserved

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-050 — measurement noise model lost

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-051 — unit conversion provenance missing

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-052 — event time and observation time conflated

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-053 — spatial/population scope widened

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-054 — applicability domain omitted

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-055 — passive observation remains passive

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-056 — measurement is incorrectly relabeled intervention

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-057 — simulation result mislabeled real-world experiment

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-058 — environment regime restriction preserved

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-059 — sample/access/time constraints lost

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-060 — measurement channel unavailable downstream

**Setup:** собрать version-pinned synthetic fixture для «Measurement, context and action semantics»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

## Robustness, misspecification, safety and authority

### T258-061 — robustness domain and model pool preserved

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-062 — robustness declared beyond finite model pool

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-063 — all current models may be inadequate

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-064 — model discrepancy alternative dropped

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-065 — information gain confused with causal identification

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-066 — parameter estimation confused with model discrimination

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-067 — safety policy ref preserved

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-068 — missing approval treated as permission

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-069 — experiment feasibility conflated with scientific value

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-070 — preregistration requirement preserved

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-071 — consumer contract version incompatible

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-072 — authority unresolved correctly blocks readiness

**Setup:** собрать version-pinned synthetic fixture для «Robustness, misspecification, safety and authority»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

## Routing, semantic fidelity, revision and replay

### T258-073 — inquiry lifecycle routed to AL-272-39

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-074 — active selection routed to AL-096

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-075 — robust design routed to AL-123

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-076 — causal design routed to AL-228

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-077 — interpretation routed to AL-041

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-078 — generic handoff contract routed to AL-332

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-079 — semantic conformance routed to AL-333

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-080 — transition contract routed to AL-334

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-081 — context compatibility routed to AL-335

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-082 — revision proposal routed to AL-330

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

### T258-083 — canonical mutation attempt blocked

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** дефект или ограничение обнаружено и типизировано; audit не исправляет исходные данные, не придумывает недостающие поля и не утверждает научную валидность.

**Статус:** NOT_STARTED.

### T258-084 — identical inputs produce deterministic report

**Setup:** собрать version-pinned synthetic fixture для «Routing, semantic fidelity, revision and replay»: diagnostic source refs, hypothesis/model portfolio, consumer contract, provenance, scope, uncertainty and owner declarations.

**Проверка:** запустить read-only AL-346 audit; сверить objective, IDs/versions, pairwise predictions, identifiability, assumptions, measurement semantics, authority and downstream route.

**Ожидаемо:** смысл и ограничения сохраняются в пределах consumer contract; source lineage, versions and scope прослеживаются; audit не присваивает гипотезе статус истины.

**Статус:** NOT_STARTED.

## 5. Required fixtures

- Version-pinned AL-345 diagnostic reports.
- Canonical hypothesis and model IDs with overlapping, nested, exclusive and joint relations.
- Open-world and finite candidate-set declarations.
- Inquiry contracts with one and multiple objectives.
- Pairwise predictions with units, ranges, outcome distributions and uncertainty.
- Structural and practical identifiability reports.
- Parameter domains, nuisance variables, latent variables, confounders and selection mechanisms.
- Sensor calibration, resolution, noise and measurement-error models.
- Different time windows, spatial scopes, populations and operating regimes.
- Passive observations, additional measurements, interventions and simulations.
- Model discrepancy and all-candidate-models-inadequate cases.
- Feasibility, safety, authority and preregistration references.
- Consumer contract versions and generic owner verdicts.
- Semantic-loss and deterministic-replay fixtures.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 45: WRITTEN.
- EXP-258 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A successful audit means only that the diagnostic-to-inquiry mapping preserves the declared information required by a specific consumer contract, source snapshot and scope. It does not prove that the hypothesis portfolio is exhaustive, that the models are true, or that a proposed experiment is valid or safe to execute.
